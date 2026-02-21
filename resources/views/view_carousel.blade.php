@vite('resources/css/view_carousel.css')

<link rel="stylesheet" href="{{ asset('css/view_carousel.css') }}">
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

<div class="carousel-list">
    <h2>View Carousel Items</h2>
   
    @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
    @endif

    @foreach($carousels as $carousel)
    <div class="carousel-item-box">
        <img src="{{ asset('carousel/' . $carousel->image) }}" alt="{{ $carousel->title }}">
        <h3>{{ $carousel->title }}</h3>
        <p>{{ $carousel->caption }}</p>
        <a href="{{ route('carousel.edit', $carousel->id) }}">Edit</a>
        <form action="{{ route('carousel.delete', $carousel->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
    @endforeach
</div>
<a href="{{ url('upload_carousel') }}" class="floating-plus" title="Add New Author">
    <i class="fas fa-plus"></i> </a>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">