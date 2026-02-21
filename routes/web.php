<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CarouselController;

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
// use App\Http\Controllers\AuthController;

use App\Http\Controllers\ProductViewController;

use App\Http\Controllers\ContactController;


// Public Routes
// Route::get('/', function () {
//     return view('welcome');
// });

// 🔐 Admin Auth Routes (public)


    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin_dashboard');
    })->name('admin.dashboard');

    // Product Management
    Route::get('/add_product_admin', function () {
        return view('add_product_admin');
    })->name('product.add');

    Route::post('/add_product_admin', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product_list_admin', [ProductController::class, 'index'])->name('product.list');
    Route::get('/product_list_admin/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/edit_product_admin/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product_list_admin/{id}', [ProductController::class, 'destroy'])->name('product.delete');

    // Carousel Management
    Route::get('/upload_carousel', [CarouselController::class, 'showUploadForm'])->name('carousel.upload');
    Route::post('/upload_carousel', [CarouselController::class, 'store'])->name('carousel.store');
    Route::get('/view_carousel', [CarouselController::class, 'view'])->name('carousel.view');
    Route::get('/edit_carousel/{carousel}', [CarouselController::class, 'edit'])->name('carousel.edit');
    Route::put('/edit_carousel/{carousel}', [CarouselController::class, 'update'])->name('carousel.update');
    Route::delete('/edit_carousel/{carousel}', [CarouselController::class, 'destroy'])->name('carousel.delete');




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');


// Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');


// Route::get('/register', [AuthController::class, 'showRegister']);
// Route::post('/register', [AuthController::class, 'register']);

// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route::middleware('auth')->group(function () {
Route::get('/cart', [CartController::class, 'index'])->name('cart.show');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    // });






Route::get('/product/{id}', [ProductViewController::class, 'show'])->name('product.view');
// routes/web.php

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'show'])
     ->name('product.show');


   Route::get('/about', function () {
    return view('about');
})->name('about');

   Route::get('/contact', function () {
    return view('contact');
})->name('contact');



Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
