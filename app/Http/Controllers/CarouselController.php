<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carousel;

class CarouselController extends Controller
{
    public function showUploadForm()
    {
        return view('upload_carousel');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filename = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('carousel'), $filename);

        Carousel::create([
            'title' => $validated['title'],
            'caption' => $validated['caption'],
            'image' => $filename,
        ]);

        return redirect()->route('carousel.view')->with('success', 'Carousel item added!');
    }

    public function view()
    {
        $carousels = Carousel::all();
        return view('view_carousel', compact('carousels'));
    }

    public function edit(Carousel $carousel)
    {
        return view('edit_carousel', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('carousel'), $filename);
            $carousel->image = $filename;
        }

        $carousel->title = $validated['title'];
        $carousel->caption = $validated['caption'];
        $carousel->save();

        return redirect()->route('carousel.view')->with('success', 'Carousel updated!');
    }

    public function destroy(Carousel $carousel)
    {
        $imagePath = public_path('carousel/' . $carousel->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $carousel->delete();
        return redirect()->route('carousel.view')->with('success', 'Carousel deleted!');
    }
}
