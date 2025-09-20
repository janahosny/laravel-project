<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
@extends('layout.master')
@section('content')
<div class="container" style="margin-top:200px">
<table id="myTable" class="display">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{$product->id}}</td>
            <td>{{$product->name}}</td>
            <td>{{$product->price}}</td>
            <td>{{$product->quantity}}</td>
            <td><img style="height: 100px" src="{{asset($product->img)}}" alt=""></td>
            <td>
				<form class="margin-left:50px" action="{{route('products.destroy' , $product->id) }}" method="post">
			    @csrf
				@method('delete')
				<button type="submit" class="btn btn-danger" name="delete" style="width: 140px;border-radius:40px;height:50px;margin-top:5px;margin-bottom:5px">حذف المنتج</button>
				</form>
				<a href="{{route('products.edit' , $product->id)}}" class="btn btn-success" style="width: 140px;border-radius:40px;height:50px">تعديل المنتج</a>
				<a href="{{route('productsPhotos.index' , $product->id)}}" class="btn btn-primary" style="width: 140px;border-radius:40px;height:50px">اضافة صور للمنتح</a>
						
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{$products->links()}}
</div>
<script>
    $(document).ready(function(){
    let table = new DataTable('#myTable');
        
    });
</script>
@endsection
<style>
    svg{
        height: 50px;
    }
</style>