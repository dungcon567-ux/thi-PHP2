<?php
namespace App\Models;

use App\Model;

class Product extends Model 
{
    public function getAll()
    {
        $sql="SELECT p.*, c.name AS cate_name
        FROM products p
        INNER JOIN categories c ON c.id=p.category_id
        ORDER BY p.id DESC";
        $stmt=$this->connection->executeQuery($sql);
        return $stmt->fetchAllAssociative();
    }
    public function findbyid($id)
    {
        $sql="SELECT p.*, c.name AS cate_name
        FROM products p
        INNER JOIN categories c ON c.id=p.category_id
        WHERE p.id = :id";
        $stmt=$this->connection->executeQuery($sql,['id'=>$id]);
        return $stmt->fetchAssociative();
    }
    public function insert($data)
    {
        return $this->connection->insert('products',[
            'category_id'=>$data['category_id'],
            'name'=>$data['name'],
            'description'=>$data['description'],
            'img_thumnail'=>$data['img_thumnail'],
            'create_at'=>$data['create_at'],
            
        ]);
    }
    public function update($id,$data)
    {
        return $this->connection->update('products',[
            'category_id'=>$data['category_id'],
            'name'=>$data['name'],
            'description'=>$data['description'],
            'img_thumnail'=>$data['img_thumnail'],
            'update_at'=>$data['update_at'],
            
        ],['id'=>$id]);
    }
    public function delete($id)
    {
        return $this->connection->delete('products',['id' => $id]);
    }
}