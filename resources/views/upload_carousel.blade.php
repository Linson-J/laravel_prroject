@vite('resources/css/carousel.css')

<link rel="stylesheet" href="{{ asset('css/carousel.css') }}">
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

<div class="carousel-form">
    <h2>Upload Carousel Item</h2>
   
    <form action="{{ route('carousel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" placeholder="Title">
        <textarea name="caption" placeholder="Caption"></textarea>
        <input type="file" name="image" required>
        <button type="submit">Upload</button>
    </form>
    <a href="view_carousel">View_Carousel</a>
</div>
