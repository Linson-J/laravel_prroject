@vite('resources/css/product_list_admin.css')

<link rel="stylesheet" href="{{ asset('css/product_list_admin.css') }}">
<a href="{{ route('admin.dashboard') }}" class="back-button">
    ← Back to Dashboard
</a>

<style>
.back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    background-color: #f44336; /* red */
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    transition: background-color 0.3s ease;
}
.back-button:hover {
    background-color: #d32f2f;
}
</style>


<div class="product-list">
    <h2>Product List</h2>
    

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @foreach($products as $product)
        <div class="product-card">
            <img src="{{ asset('products/' . $product->product_photo) }}" alt="{{ $product->product_name }}">
            <h3>{{ $product->product_name }}</h3>
            <p>₹{{ $product->product_price }}</p>
            <p>{{ $product->product_category }}</p>
            <p>{{ $product->product_description }}</p>
            <a href="{{ route('product.edit', $product->id) }}">Edit</a>
            <form action="{{ route('product.delete', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @endforeach
</div>
<a href="{{ url('add_product_admin') }}" class="floating-plus" title="Add New Product">
    <i class="fas fa-plus"></i> </a>
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">