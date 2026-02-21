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
    <h2>Edit Carousel Item</h2>
    
    <form action="{{ route('carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $carousel->title }}">
        <textarea name="caption">{{ $carousel->caption }}</textarea>
        <img src="{{ asset('carousel/' . $carousel->image) }}" alt="Current Image" width="300">
        <input type="file" name="image">
        <button type="submit">Update</button>
    </form>
</div>
