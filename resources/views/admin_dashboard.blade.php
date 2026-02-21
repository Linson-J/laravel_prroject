@vite('resources/css/admin_dashboard.css')
<link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Carnelian Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="dashboard-container">
    <header>
        <h1>Carnelian Admin Panel</h1>
       
    </header>

    <div class="dashboard-links">
        <a href="{{ route('product.store') }}">➕ Add Product</a>
        <a href="{{ route('product.list') }}">📦 Product List</a>
        <a href="{{ route('carousel.upload') }}">🖼️ Upload Carousel</a>
        <a href="{{ route('carousel.view') }}">🎠 View Carousel</a>
    </div>
</div>
</body>
</html>
