@vite('resources/css/product.css')
@include('header')

@section('content')
<div class="product-container">
    @if(session('success'))
        <div class="alert alert-success fade-in">{{ session('success') }}</div>
    @endif

    <div class="product-card fade-in-up">
        <img src="{{ asset('products/'.$product->photo) }}" alt="{{ $product->name }}" class="product-image">

        <div class="product-details">
            <h2>{{ $product->name }}</h2>
            <p class="category">{{ $product->category }}</p>
            <p class="description">{{ $product->description }}</p>
            <p class="price">₹{{ number_format($product->price, 2) }}</p>

            <form action="{{ route('cart.add') }}" method="POST" class="action-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="add-btn">Add to Cart</button>
            </form>

            <form action="{{ route('buy.now') }}" method="POST" class="action-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="buy-btn">Buy Now</button>
            </form>
        </div>
    </div>

    <h3 class="suggest-title">You might also like</h3>
    <div class="suggestions">
        @foreach($suggestions as $suggest)
            <div class="suggest-card">
                <img src="{{ asset('products/'.$suggest->photo) }}" alt="{{ $suggest->name }}">
                <h4>{{ $suggest->name }}</h4>
                <p>₹{{ number_format($suggest->price, 2) }}</p>
                <a href="{{ route('product.view', $suggest->id) }}" class="view-btn">View</a>
            </div>
        @endforeach
    </div>
</div>
@endsection
