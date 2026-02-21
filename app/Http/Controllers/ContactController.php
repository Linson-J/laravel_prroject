<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Example: Just return response
        return back()->with('success', 'Message sent successfully!');
    }
}
