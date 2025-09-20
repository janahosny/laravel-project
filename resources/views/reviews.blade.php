@extends('layout.master')

@section('content')
{{-- @dd($reviews) --}}

	<div class="testimonail-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 offset-lg-1 text-center">
					<div class="testimonial-sliders">
                        @foreach ($reviews as $item)
                            
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="{{asset('assets/img/avaters/avatar1.png')}}" alt="">
							</div>
							<div class="client-meta">
								<h3>{{$item->name}} <span>{{$item->email}} </span></h3>
								<p class="testimonial-body">
									{{$item->msg}} </p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
                        @endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

