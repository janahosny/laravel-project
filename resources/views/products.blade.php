@extends('layout.master')
@section('content')
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>احدث صيحات الموضة والتسوق</p>
						<h1>Shop</h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

	<!-- products -->
	<div class="product-section mt-150 mb-150">
		<div class="container">

			<div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                            <li class="active" data-filter="*">All</li>
							@foreach ($categories as $cat)
	                            <li data-filter="._{{$cat->id}}">{{$cat->name}}</li>
							@endforeach
							
                            {{-- <li data-filter=".berry">Berry</li>
                            <li data-filter=".lemon">Lemon</li> --}}
                        </ul>
                    </div>
                </div>
            </div>

			<div class="row product-lists">
            @foreach ($products as $product)

				<div class="col-lg-4 col-md-6 text-center _{{$product->category_id}}">
					<div class="single-product-item">
						<div class="product-image">
							<a href="{{route('products.details' , $product->id)}}"><img height="300px" src="{{asset($product->img)}}" alt=""></a>
						</div>
						<h3>{{$product->name}}</h3>
						<p class="product-price"><span>Per Kg</span> {{$product->price}}$ </p>
						{{-- <a href="cart.html" class="cart-btn" 
						onclick="event.preventDefault();
						document.getElementById('add-to-cart').submit();"
						>
							<i class="fas fa-shopping-cart"></i> Add to Cart</a>
							<form id="add-to-cart" action="{{ route('cart.store' , $product->id) }}" method="POST" class="d-none">
                                        @csrf
                                    </form> --}}
							
						<a href="{{route('cart.store' ,$product->id )}}" class="cart-btn"> <i class="fas fa-shopping-cart"></i> Add to Cart</a>  
						{{-- ونروح نغير البوست للجيت في الراوت --}}

						@if(Auth::user() && Auth::user()->role =='admin')
						<form class="margin-left:50px" action="{{route('products.destroy' , $product->id) }}" method="post">
							@csrf
							@method('delete')
						<button type="submit" class="btn btn-danger" name="delete" style="width: 140px;border-radius:40px;height:50px;margin-top:5px;margin-bottom:5px">Delete</button>
						</form>
						<a href="{{route('products.edit' , $product->id)}}" class="btn btn-success" style="width: 140px;border-radius:40px;height:50px">Edit</a>
						<br>
						@endif
					</div>
				</div>
				@endforeach
				<div class="text-center" style="margin: 0px auto">
				{{$products->links()}}
				</div>
			</div>

			{{-- <div class="row">
				<div class="col-lg-12 text-center">
					<div class="pagination-wrap">
						<ul>
							<li><a href="#">Prev</a></li>
							<li><a href="#">1</a></li>
							<li><a class="active" href="#">2</a></li>
							<li><a href="#">3</a></li>
							<li><a href="#">Next</a></li>
						</ul>
					</div>
				</div>
			</div> --}}
		</div>
	</div>
	<!-- end products -->

	<!-- logo carousel -->
	<div class="logo-carousel-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="logo-carousel-inner">
						<div class="single-logo-item">
							<img src="assets/img/company-logos/1.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/2.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/3.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/4.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/5.png" alt="">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end logo carousel -->

@endsection
<style>
	svg{
		height: 50px !important;
	}
</style>