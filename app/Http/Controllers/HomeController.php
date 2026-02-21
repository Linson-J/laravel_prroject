<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Carousel;

class HomeController extends Controller
{
  public function index(Request $request)
{
    $carousels = Carousel::all();

    // Get distinct categories
    $categories = Product::select('product_category')->distinct()->get();

    // Check if category filter applied
    $category = $request->query('category');

    if ($category && $category !== 'all') {
        $products = Product::where('product_category', $category)->get();
    } else {
        $products = Product::all();
    }

    return view('home', compact('carousels', 'products', 'categories', 'category'));
}

}
