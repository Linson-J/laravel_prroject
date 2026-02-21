@vite('resources/css/cart.css')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <title>Cart</title>
</head>

<body>

<!-- ✅ Small Header Added -->
<header class="mini-header">
    <div class="header-left">
        <a href="{{ route('home') }}" class="back-btn">← Back</a>
    </div>

    <div class="header-center">
        <h1 class="header-title">Cart</h1>
    </div>

    <div class="header-right">
        <a href="{{ route('home') }}" class="home-icon">🏠</a>
    </div>
</header>
<!-- END Header -->

<div class="cart-container">

    <h2 class="page-title">🛒 Your Cart</h2>

    @if(empty($cart))
        <p class="empty-msg">Your cart is empty</p>

    @else
        @foreach($cart as $index => $item)

        <div class="cart-card" data-id="{{ $index }}">

            <div class="img-section">
                <img src="{{ asset('products/'.$item['photo']) }}" class="cart-img">
            </div>

            <div class="details-section">

                <h3 class="product-title">{{ $item['name'] }}</h3>
                <p class="product-price">₹{{ $item['price'] }}</p>

                <div class="qty-box">
                    <button class="qty-btn dec">−</button>
                    <input type="number" class="qty-input" value="{{ $item['quantity'] }}">
                    <button class="qty-btn inc">+</button>
                </div>

                <label class="gift-box">
                    <input type="checkbox" class="gift-check" {{ $item['gift'] ? 'checked' : '' }}>
                    Add Gift Wrap (₹50)
                </label>
            </div>

            <div class="price-section">
                <p>Line Total: ₹<span class="line-total">{{ $item['price'] * $item['quantity'] }}</span></p>
                <p>Gift: ₹<span class="gift-charge">{{ $item['gift'] ? 50 * $item['quantity'] : 0 }}</span></p>

                <button class="remove-btn">Remove</button>
            </div>

        </div>

        @endforeach
    @endif


    @if(!empty($cart))
    <div class="cart-summary">
        <h3>Order Summary</h3>

        <div class="summary-row">
            <span>Subtotal</span>
            <span>₹<span id="subtotal">{{ $subtotal }}</span></span>
        </div>

        <div class="summary-row">
            <span>Gift Charges</span>
            <span>₹<span id="giftTotal">{{ $giftTotal }}</span></span>
        </div>

        <div class="summary-total">
            <span>Total</span>
            <span>₹<span id="grandTotal">{{ $total }}</span></span>
        </div>

        <button class="checkout-btn">Proceed to Checkout</button>
    </div>
    @endif

</div>

<script src="{{ asset('js/cart.js') }}"></script>

</body>
</html>
