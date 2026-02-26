@extends('layouts.admin')

@section('title', 'Chi tiết sản phẩm')

@section('content')
    <h2>Chi tiết sản phẩm</h2>
    <table class="table">
        <thead>
            <th>Category name</th>
            <th>Name</th>
            <th>Image</th>
            <th>Description</th>
            <th>Create at</th>
            <th>Update at</th>
        </thead>
        <tbody>
            
                <tr>
                    <td>{{$product['cate_name']}}</td>
                    <td>{{$product['name']}}</td>
                    <td>
                        <img src="{{file_url($product['img_thumnail'])}}" width="100px" alt="Ảnh">
                    </td>
                    <td>{{$product['description']}}</td>
                    <td>{{$product['create_at']}}</td>
                    <td>{{$product['update_at']}}</td>
                </tr>

        </tbody>
    </table>
@endsection
