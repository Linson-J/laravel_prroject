@vite('resources/css/header.css')

<header class="site-header">
    
    <div class="container-fluid d-flex align-items-center justify-content-between header-container">

        <!-- Logo -->
        <div class="header-logo">
            <a href="{{ url('/home') }}">
                <img src="{{ asset('images/logo/logo.jpg') }}" alt="Logo">
            </a>
        </div>

        <!-- Search Bar
        <div class="header-search d-none d-md-flex">
            <form action="{{ url('/search') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Search products..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div> -->
        <!-- Mobile Slide Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ url('/contact') }}">Contact</a>
    </div>

        <!-- Right Section -->
        <div class="header-right d-flex align-items-center">

            <!-- Contact -->
            <div class="header-contact d-none d-lg-flex flex-column text-end">
<!-- <img src="{{ asset('icons/phone.svg') }}" width="24" height="24" alt="Phone"> -->
                <span class="support-text">24/7 Support</span>
                <span class="phone-number">+91 98765 43210</span>
            </div>

            <!-- Cart -->
            <div class="header-cart ms-4">
                <a href="{{ route('cart.show') }}" class="cart-icon">
<img src="{{ asset('icons/cart.svg') }}" width="24" height="24" alt="Cart">
                    <span class="cart-count">{{ count(session('cart', [])) }}</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Mobile Search -->
    <!-- <div class="mobile-search d-md-none px-3 pb-2">
        <form action="{{ url('/search') }}" method="GET" class="search-form">
            <input type="text" name="query" placeholder="Search products..." required>
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div> -->
</header>