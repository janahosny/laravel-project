@extends('layout.master')
@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

	<div class="text-center" style="margin-left: 200px">
<div class="contact-from-section mt-150 mb-150 ">
		<div class="container ">
			<div class="row">
				<div class="col-lg-8 mb-5 mb-lg-0">
					<div class="form-title">
						<h3><span class="orange-text">Add</span> Products</h3>
						{{-- <img src="data:image/png;base64,{{base64_encode($QrCode)}}" alt="QrCode"> --}}
						{!! $QrCode !!}
						{!! $barcode !!}

						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p></div>
				 	<div id="form_status"></div>
					<div class="contact-form">
						{{-- @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}
						<form method="POST" enctype="multipart/form-data" action="{{ route('products.update' , $product->id) }}" id="fruitkha-contact" onSubmit="return valid_datas( this );">
							@csrf
							@method('PUT')
							<p>
								<input type="text" placeholder="Name" name="name" id="name" value={{$product->name}}>
								<span class="text-danger">	
								@error('name')
							{{$message}}
									@enderror
									</span>
								<input type="text" placeholder="Price" name="price" id="price" value={{$product->price}}>
							<span class="text-danger">	
								@error('price')
							{{$message}}
									@enderror
									</span>
							</p>
							<p>
							  <input class="form-control" type="file" name="img" id="img" style="height:50px" value={{$product->img}}>
					<span class="text-danger">	 
								@error('img')
							{{$message}}
									@enderror
									</span>
								<input type="text" placeholder="Quantity" style="width: 100%;margin-top:10px" name="quantity" id="quantity" value={{$product->quantity}} >
							<span class="text-danger">	
								@error('quantity')
							{{$message}}
									@enderror
									</span>
							</p>
							<p>
								<select name="catid" class="form-select form-select-sm" aria-label="Small select example" style="width: 100%;height:50px">
  <option selected disabled value="" >Category Name</option>
  @foreach ($cat as $item)
	    <option value="{{$item->id}}" @selected($item->id == $product->category_id)>{{$item->name}}</option>
  @endforeach

</select>
							<span class="text-danger">	
								@error('category name')
							{{$message}}
									@enderror
									</span>
							</p>

							<p><textarea name="description" id="message" cols="30" rows="10" >{{$product->decription}}</textarea></p>
							<span class="text-danger">	
								@error('description')
							{{$message}}
									@enderror
									</span>
							<input type="hidden" name="token" value="FsWga4&@f6aw" />
							<p><input type="submit" value="Edit"></p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	@endsection