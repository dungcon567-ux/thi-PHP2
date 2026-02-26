<?php
namespace App\Controllers;

use App\Controller;
use App\Models\Category;
use App\Models\Product;
use Rakit\Validation\Validator;

class ProductController extends  Controller
{
    private $modelProduct;
    private $modelCategory;
    private $validator;
    public function __construct()
    {
        $this->modelProduct=new Product();
        $this->modelCategory=new Category();
        $this->validator=new Validator();
    }
    public function index()
    {
        $products=$this->modelProduct->getAll();
        return view('products.index',compact('products'));
    }
    public function show($id)
    {
        $product=$this->modelProduct->findbyid($id);
        return view('products.show',compact('product'));
    }
    public function create()
    {
        $categories=$this->modelCategory->getAll();
        return view('products.create',compact('categories'));
    }
    public function store()
    {
        $data=[
            'category_id'=>$_POST['category_id'],
            'name'=>$_POST['name'],
            'description'=>$_POST['description'],
            'create_at'=>date('Y-m-d H:i:s'),
        ];
        $rules=[
            'category_id'=>'required',
            'name'=>'required|max:50',
            'description'=>'max:255',
        ];
        $error=$this->validate($this->validator,$data,$rules);
        if(!empty($error)){
            setFlash('error',reset($error));
            return redirect('product/create');
        }
        if(is_upload('img_thumnail')){
            $data['img_thumnail']=$this->uploadFile($_FILES['img_thumnail'],'products');
        }else{
            $data['img_thumnail']=null;
        }
        $this->modelProduct->insert($data);
        redirect('/products');
    }

    public function edit($id)
    {
        $categories=$this->modelCategory->getAll();
        $product=$this->modelProduct->findbyid($id);
        return view('products.edit',compact('categories','product'));
    }
    public function update($id)
    {
        $data=[
            'category_id'=>$_POST['category_id'],
            'name'=>$_POST['name'],
            'description'=>$_POST['description'],
            'update_at'=>date('Y-m-d H:i:s'),
        ];
        $rules=[
            'category_id'=>'required',
            'name'=>'required|max:50',
            'description'=>'max:255',
        ];
        $error=$this->validate($this->validator,$data,$rules);
        if(!empty($error)){
            setFlash('error',reset($error));
            return redirect('product/create');
        }
        $product=$this->modelProduct->findbyid($id);
        if(is_upload('img_thumnail')){
            if(!empty($product['img_thumnail']) && file_exists($product['img_thumnail'])){
                unlink($product['img_thumnail']);
            }
            $data['img_thumnail']=$this->uploadFile($_FILES['img_thumnail'],'products');
        }else{
            $data['img_thumnail']=$product['img_thumnail'];
        }
        $this->modelProduct->update($id,$data);
        redirect('/products');
    }
    public function destroy($id)
    {
        $product=$this->modelProduct->findbyid($id);
        $imagePath=$product['img_thumnail'];
        $delete=$this->modelProduct->delete($id);
        if ($delete >0) {
            if(!empty($imagePath)&& file_exists($imagePath)){
                unlink($imagePath);
            }
        }
        redirect('products');
    }
}