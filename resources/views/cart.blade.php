	@extends('layout.master')
    @section('content')
        
    <!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>Fresh and Organic</p>
						<h1>Cart</h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

	<!-- cart -->
	<div class="cart-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="cart-table-wrap">
						<table class="cart-table">
							<thead class="cart-table-head">
								<tr class="table-head-row">
									<th class="product-remove"></th>
									<th class="product-image">Product Image</th>
									<th class="product-name">Name</th>
									<th class="product-price">Price</th>
									<th class="product-quantity">Quantity</th>
									<th class="product-total">Total</th>
								</tr>
							</thead>
							<tbody>
								@php
										$t = 0
									@endphp
                                @foreach($cart as $c)
                                {{-- @dd($c) --}}
								<tr class="table-body-row">
									<td class="product-remove"><form method="post" action="{{route('cart.destroy' , $c->id)}}">@csrf @method('delete')<button type="submit"><i class="far fa-window-close"></i></button></form></td>
									<td class="product-image"><img src={{asset($c->product->img)}} alt=""></td>   
									{{-- مهممممممممممم --}}
									<td class="product-name">{{$c->product->name}}</td>
									<td class="product-price">${{$c->product->price}}</td>
									<td class="product-quantity"><input type="number" placeholder="0" value="{{$c->quantity}}"></td>
									{{-- <td class="product-total">{{$c->quantity}}</td> --}}
									
									<td class="product-total">${{$c->quantity * $c->product->price}} 
										@php
											$t += $c->quantity * $c->product->price
										@endphp
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="total-section">
						<table class="total-table">
							<thead class="total-table-head">
								<tr class="table-total-row">
									<th>Total</th>
									<th>Price</th>
								</tr>
							</thead>
							<tbody>
					
								<tr class="total-data">
									<td><strong>Total: </strong></td>
									<td>{{$t}}</td>
								</tr>
							</tbody>
						</table>
						<div class="cart-buttons">
							<a href="{{route('cart.checkoutForm')}}" class="boxed-btn black">Check Out</a>
						</div>
					</div>

					{{-- <div class="coupon-section">
						<h3>Apply Coupon</h3>
						<div class="coupon-form-wrap">
							<form action="index.html">
								<p><input type="text" placeholder="Coupon"></p>
								<p><input type="submit" value="Apply"></p>
							</form>
						</div>
					</div> --}}
				</div>
			</div>
		</div>
	</div>
	<!-- end cart -->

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

