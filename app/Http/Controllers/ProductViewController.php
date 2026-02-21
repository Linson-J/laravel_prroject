<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductViewController extends Controller
{
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $suggestions = Product::where('category', $product->category)
                              ->where('id', '!=', $id)
                              ->take(4)
                              ->get();

        return view('product', compact('product', 'suggestions'));
    }
}

