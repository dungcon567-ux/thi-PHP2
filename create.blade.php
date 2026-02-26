@extends('layouts.admin')

@section('title', 'Thêm sản phẩm')

@section('content')
    <h2>Thêm sản phẩm</h2>

    @if (@isset($_SESSION['flash']['error']))
        <div class="alert alert-danger">{{$_SESSION['flash']['error']}}</div>
        <?php unset($_SESSION['flash']) ?>
    @endif
    <form action="{{route('product/store')}}" method="POST" enctype="multipart/form-data">
        <div>
            Danh mục:
            <select name="category_id" id="">
                @foreach ($categories as $c)
                    <option value="{{$c['id']}}">{{$c['name']}}</option>
                @endforeach
            </select>
            <br>Tên sản phẩm:
            <input type="text" name="name" id="">

            <br>Hình ảnh:
            <input type="file" name="img_thumnail" id="">

            <br>Mô tả:
            <br><textarea name="description" id="" cols="30" rows="10"></textarea><br>

            <button type="submit">Lưu</button>
        </div>
    </form>
@endsection
