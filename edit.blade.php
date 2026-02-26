@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
    <h2>Sửa sản phẩm</h2>

    @if (@isset($_SESSION['flash']['error']))
        <div class="alert alert-danger">{{$_SESSION['flash']['error']}}</div>
        <?php unset($_SESSION['flash']) ?>
    @endif
    <form action="{{route('product/update/' .$product['id'])}}" method="POST" enctype="multipart/form-data">
        <div>
            Danh mục:
            <select name="category_id" id="">
                @foreach ($categories as $c)
                    <option value="{{$c['id']}}" <?= $c['id']==$product['category_id'] ? 'selected' : '' ?>>{{$c['name']}}</option>
                @endforeach
            </select>
            <br>Tên sản phẩm:
            <input type="text" name="name" id="" value="{{$product['name']}}">

            <br>Hình ảnh:
            <input type="file" name="img_thumnail" id="">
            <img src="{{file_url($product['img_thumnail'])}}" width="100px" alt="Ảnh">

            <br>Mô tả:
            <br><textarea name="description" id="" cols="30" rows="10">{{$product['description']}}</textarea><br>

            <button type="submit">Lưu</button>
        </div>
    </form>
@endsection
