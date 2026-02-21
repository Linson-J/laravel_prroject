@vite('resources/css/edit_product_admin.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product – Carnelian Admin</title>
    <link rel="stylesheet" href="{{ asset('css/edit_product_admin.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<a href="{{ route('admin.dashboard') }}" class="back-button">
    ← Back to Dashboard
</a>

<style>
.back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    background-color: #f44336;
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
.preview {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 10px;
}
</style>

<div class="container">
    <h1>Edit Product</h1>

    

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Product Name</label>
        <input type="text" name="product_name" value="{{ $product->product_name }}" required>

        <label>Price</label>
        <input type="number" name="product_price" value="{{ $product->product_price }}" required>

        <label>Category</label>
        <input type="text" name="product_category" value="{{ $product->product_category }}" required>

        <label>Description</label>
        <textarea name="product_description" required>{{ $product->product_description }}</textarea>

        <!-- MAIN IMAGE -->
        <label>Current Main Image</label>
        <img src="{{ asset('products/' . $product->product_photo) }}" alt="Main Image" class="preview">

        <label>Upload New Main Image</label>
        <input type="file" name="product_photo" accept="image/*">

        <!-- IMAGE 2 -->
        <label>Current Image 2 (Optional)</label>
        @if($product->product_photo2)
            <img src="{{ asset('products/' . $product->product_photo2) }}" alt="Image 2" class="preview">
        @else
            <p>No image uploaded</p>
        @endif

        <label>Upload New Image 2</label>
        <input type="file" name="product_photo2" accept="image/*">

        <!-- IMAGE 3 -->
        <label>Current Image 3 (Optional)</label>
        @if($product->product_photo3)
            <img src="{{ asset('products/' . $product->product_photo3) }}" alt="Image 3" class="preview">
        @else
            <p>No image uploaded</p>
        @endif

        <label>Upload New Image 3</label>
        <input type="file" name="product_photo3" accept="image/*">

        <button type="submit">Update Product</button>
    </form>
</div>
</body>
</html>
