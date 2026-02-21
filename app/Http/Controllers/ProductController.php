<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // app/Http/Controllers/ProductController.php

public function show($id)
{
    $product = Product::findOrFail($id);

    // Simple similar products: same category, exclude current, latest first, limit 6
    $similar = Product::where('product_category', $product->product_category)
                      ->where('id', '!=', $product->id)
                      ->latest()
                      ->limit(6)
                      ->get();

    return view('product.show', compact('product', 'similar'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'product_category' => 'required|string|max:255',
            'product_description' => 'required|string',

            // MAIN REQUIRED IMAGE
            'product_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            // OPTIONAL IMAGES
            'product_photo2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'product_photo3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload image 1 (REQUIRED)
        if ($request->hasFile('product_photo')) {
            $file1 = $request->file('product_photo');
            $filename1 = time() . '_' . $file1->getClientOriginalName();
            $file1->move(public_path('products'), $filename1);
            $validated['product_photo'] = $filename1;
        }

        // Upload image 2 (OPTIONAL)
        if ($request->hasFile('product_photo2')) {
            $file2 = $request->file('product_photo2');
            $filename2 = time() . '_2_' . $file2->getClientOriginalName();
            $file2->move(public_path('products'), $filename2);
            $validated['product_photo2'] = $filename2;
        }

        // Upload image 3 (OPTIONAL)
        if ($request->hasFile('product_photo3')) {
            $file3 = $request->file('product_photo3');
            $filename3 = time() . '_3_' . $file3->getClientOriginalName();
            $file3->move(public_path('products'), $filename3);
            $validated['product_photo3'] = $filename3;
        }

        Product::create($validated);

        return redirect()->back()->with('success', 'Product added successfully!');
    }


    public function index()
    {
        $products = Product::all();
        return view('product_list_admin', compact('products'));
    }


    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('edit_product_admin', compact('product'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'product_category' => 'required|string|max:255',
            'product_description' => 'required|string',

            'product_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'product_photo2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'product_photo3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::findOrFail($id);

        // IMAGE 1 UPDATE
        if ($request->hasFile('product_photo')) {
            if ($product->product_photo && file_exists(public_path('products/' . $product->product_photo))) {
                unlink(public_path('products/' . $product->product_photo));
            }

            $file1 = $request->file('product_photo');
            $filename1 = time() . '_' . $file1->getClientOriginalName();
            $file1->move(public_path('products'), $filename1);
            $validated['product_photo'] = $filename1;
        }

        // IMAGE 2 UPDATE
        if ($request->hasFile('product_photo2')) {
            if ($product->product_photo2 && file_exists(public_path('products/' . $product->product_photo2))) {
                unlink(public_path('products/' . $product->product_photo2));
            }

            $file2 = $request->file('product_photo2');
            $filename2 = time() . '_2_' . $file2->getClientOriginalName();
            $file2->move(public_path('products'), $filename2);
            $validated['product_photo2'] = $filename2;
        }

        // IMAGE 3 UPDATE
        if ($request->hasFile('product_photo3')) {
            if ($product->product_photo3 && file_exists(public_path('products/' . $product->product_photo3))) {
                unlink(public_path('products/' . $product->product_photo3));
            }

            $file3 = $request->file('product_photo3');
            $filename3 = time() . '_3_' . $file3->getClientOriginalName();
            $file3->move(public_path('products'), $filename3);
            $validated['product_photo3'] = $filename3;
        }

        $product->update($validated);

        return redirect()->route('product.list')->with('success', 'Product updated!');
    }


    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete all 3 images if exist
        $images = [
            $product->product_photo,
            $product->product_photo2,
            $product->product_photo3
        ];

        foreach ($images as $img) {
            $path = public_path('products/' . $img);
            if ($img && file_exists($path)) {
                unlink($path);
            }
        }

        $product->delete();

        return redirect()->route('product.list')->with('success', 'Product deleted!');
    }
}
