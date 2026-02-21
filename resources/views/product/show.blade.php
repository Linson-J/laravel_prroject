@vite(['resources/css/show.css'])


<div class="product-detail-page">

    {{-- ======================= MAIN PRODUCT CARD ======================= --}}
    <div class="product-card">
        
        {{-- LEFT: IMAGE SLIDER --}}
        <div class="gallery-container">
            <div class="slider-wrapper" id="imageSlider">
                
                {{-- Collect all images into an array --}}
                @php 
                    $images = [
                        $product->product_photo, 
                        $product->product_photo2, 
                        $product->product_photo3
                    ];
                @endphp

                {{-- Loop through images --}}
                @foreach($images as $img)
                    @if($img)
                        <div class="slide">
                            <img src="{{ asset('products/' . $img) }}" alt="{{ $product->product_name }}">
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Slider Navigation Buttons --}}
            <button class="slide-btn prev-btn" onclick="slideScroll(-1)">&#10094;</button>
            <button class="slide-btn next-btn" onclick="slideScroll(1)">&#10095;</button>
            
            {{-- Optional: Dots to show active slide --}}
            <div class="slider-dots">
                @foreach($images as $key => $img)
                    @if($img) <span class="dot"></span> @endif
                @endforeach
            </div>
        </div>

        {{-- RIGHT: DETAILS --}}
        <div class="details-container">
            <p class="category-tag">{{ $product->product_category }}</p>
            <h1 class="product-title">{{ $product->product_name }}</h1>
            
            <div class="price-tag">
                ₹{{ number_format($product->product_price) }}
            </div>

            <div class="description-box">
                <p>{{ $product->product_description }}</p>
            </div>

            <div class="action-buttons">
                <button class="btn btn-cart">Add to Cart</button>
                <button class="btn btn-buy">Buy Now</button>
            </div>
        </div>
    </div>

    {{-- ======================= SIMILAR PRODUCTS ======================= --}}
    @if($similar->count() > 0)
    <div class="similar-section">
        <h3>You might also like</h3>
        <div class="similar-grid">
            @foreach($similar as $item)
            <a href="{{ url('product/' . $item->id) }}" class="similar-card">
                <div class="similar-img-box">
                    <img src="{{ asset('products/' . $item->product_photo) }}" alt="{{ $item->product_name }}">
                </div>
                <div class="similar-info">
                    <h5>{{ $item->product_name }}</h5>
                    <span class="price">₹{{ number_format($item->product_price) }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
    function slideScroll(direction) {
        const slider = document.getElementById('imageSlider');
        const scrollAmount = slider.clientWidth; // Scroll by one image width
        slider.scrollBy({
            left: scrollAmount * direction,
            behavior: 'smooth'
        });
    }
</script>

