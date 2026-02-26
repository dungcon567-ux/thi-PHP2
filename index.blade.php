@extends('layouts.admin')

@section('title', 'Danh sách sản phẩm')

@section('content')
    <h2>Danh sách sản phẩm</h2>
    <table class="table">
        <thead>
            <th>STT</th>
            <th>Category name</th>
            <th>Name</th>
            <th>Image</th>
            <th>Create at</th>
            <th>Update at</th>
            <th>Action</th>
        </thead>
        <tbody>
            @foreach ($products as $index => $p)
                <tr>
                    <td>{{$index + 1}}</td>
                    <td>{{$p['cate_name']}}</td>
                    <td>{{$p['name']}}</td>
                    <td>
                        <img src="{{file_url($p['img_thumnail'])}}" width="100px" alt="Ảnh">
                    </td>
                    <td>{{$p['create_at']}}</td>
                    <td>{{$p['update_at']}}</td>
                    <td>
                        <a href="{{route('product/show/' .$p['id'])}}">Show</a>
                        <a href="{{route('product/edit/' .$p['id'])}}">edit</a>
                        <form action="{{route('product/destroy/'.$p['id'])}}" method="POST" onsubmit="return confirm('chắc chắn không')">
                            <button type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
