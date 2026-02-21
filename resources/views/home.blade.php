@vite('resources/css/home.css')
@include('header')

<title>Home Page</title>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

<!-- Font Awesome -->
<link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">

<!-- Bootstrap Bundle JS -->
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>


<!-- Custom CSS -->

<link rel="stylesheet" href="{{ asset('css/home.css') }}">


<!-- ================== Carousel Section ================== -->
@if(isset($carousels) && count($carousels) > 0)
<div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($carousels as $key => $carousel)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset('carousel/'.$carousel->image) }}" class="d-block w-100 carousel-img" alt="{{ $carousel->title ?? '' }}">
            <div class="carousel-caption d-none d-md-block">
                <h5>{{ $carousel->title ?? '' }}</h5>
                <p>{{ $carousel->caption ?? '' }}</p>
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>
@endif
<br>
<br>
<!-- start features Area -->
	<section class="features-area section_gap">
		<div class="container">
			<div class="row features-inner">
				<!-- single features -->
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="single-features">
						<div class="f-icon">
<img src="{{ asset('images/features/f-icon1.png') }}" alt="">
						</div>
						<h6>Free Delivery</h6>
						<p>Free Shipping on all order</p>
					</div>
				</div>
				<!-- single features -->
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="single-features">
						<div class="f-icon">
<img src="{{ asset('images/features/f-icon2.png') }}" alt="">
						</div>
						<h6>Return Policy</h6>
						<p>Free Shipping on all order</p>
					</div>
				</div>
				<!-- single features -->
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="single-features">
						<div class="f-icon">
<img src="{{ asset('images/features/f-icon3.png') }}" alt="">
						</div>
						<h6>24/7 Support</h6>
						<p>Free Shipping on all order</p>
					</div>
				</div>
				<!-- single features -->
				<div class="col-lg-3 col-md-6 col-sm-6">
					<div class="single-features">
						<div class="f-icon">
<img src="{{ asset('images/features/f-icon4.png') }}" alt="">
						</div>
						<h6>Secure Payment</h6>
						<p>Free Shipping on all order</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- end features Area -->
<!-- ================== Categories Section ================== -->
<div class="categories-container">
    <h2 class="cat-title">Shop by Category</h2>
    <div class="categories">
        <!-- Show "All" button -->
        <a href="{{ url('/') }}" 
           class="category-btn {{ !isset($category) || $category === 'all' ? 'active' : '' }}">
           All
        </a>

        @if(isset($categories) && count($categories) > 0)
            @foreach($categories as $cat)
                <a href="{{ url('/?category='.$cat->product_category) }}" 
                   class="category-btn {{ (isset($category) && $category === $cat->product_category) ? 'active' : '' }}">
                    {{ $cat->product_category }}
                </a>
            @endforeach
        @endif
    </div>
</div>

<!-- ================== Products Section ================== -->
<div class="container mt-5">
    <div class="row">
        @if(isset($products) && count($products) > 0)
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3 mb-4">

                <div class="card product-card h-100 text-center">

                    <div class="product-image-wrapper">
                        <a href="{{ route('product.show', $product->id) }}">
                            <img src="{{ asset('products/'.$product->product_photo) }}" 
                                 class="card-img-top product-image" 
                                 alt="Product Image">
                        </a>
                    </div>

                    <div class="card-body">

                        <h5 class="product-name">
                            <a href="{{ route('product.show', $product->id) }}" class="product-link">
                                {{ $product->product_name }}
                            </a>
                        </h5>

                        <p class="product-price">₹{{ $product->product_price }}</p>

                        <!-- BUTTONS -->
                        <div class="product-btn-row">

    <!-- ADD TO CART -->
    <form action="{{ route('cart.add') }}" method="POST" class="cart-form w-100">
        @csrf
        <input type="hidden" name="product_name" value="{{ $product->product_name }}">
        <input type="hidden" name="product_price" value="{{ $product->product_price }}">
        <input type="hidden" name="product_photo" value="{{ $product->product_photo }}">
        <input type="hidden" name="buy_now" value="0">

        <button type="submit" class="btn product-btn btn-cart w-100">
            Add to Cart
        </button>
    </form>

    <!-- BUY NOW → ADD + REDIRECT -->
    <form action="{{ route('cart.add') }}" method="POST" class="w-100">
        @csrf
        <input type="hidden" name="product_name" value="{{ $product->product_name }}">
        <input type="hidden" name="product_price" value="{{ $product->product_price }}">
        <input type="hidden" name="product_photo" value="{{ $product->product_photo }}">
        <input type="hidden" name="buy_now" value="1">

        <button type="submit" class="btn product-btn btn-buy w-100">
            Buy Now
        </button>
    </form>

</div>


                    </div>

                </div>

            </div>
            @endforeach
        @else
            <p class="text-center">No products available.</p>
        @endif
    </div>
</div>
<!-- ================== Products End Section ================== -->

@include('footer')
