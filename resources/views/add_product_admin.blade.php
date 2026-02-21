@vite('resources/css/admin_product.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product – Carnelian Ornaments</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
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

<div class="form-container">
    <h1>Add New Product</h1>


    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Product Name</label>
        <input type="text" name="product_name" required>

        <label>Product Price</label>
        <input type="number" name="product_price" step="0.01" required>

        <label>Product Category</label>
        <input type="text" name="product_category" required>

        <label>Product Description</label>
        <textarea name="product_description" rows="4" required></textarea>

        <!-- MAIN IMAGE (Required) -->
        <label>Product Photo (Main Image)</label>
        <input type="file" name="product_photo" accept="image/*" required>

        <!-- OPTIONAL IMAGE 2 -->
        <label>Product Photo 2 (Optional)</label>
        <input type="file" name="product_photo2" accept="image/*">

        <!-- OPTIONAL IMAGE 3 -->
        <label>Product Photo 3 (Optional)</label>
        <input type="file" name="product_photo3" accept="image/*">

        <button type="submit">Add Product</button>
    </form>

    <a href="{{ route('product.list') }}" class="logout-btn">Product View</a>
</div>

</body>
</html>
