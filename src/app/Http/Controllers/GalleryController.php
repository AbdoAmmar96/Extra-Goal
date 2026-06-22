<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest('published_at')->get();
        return view('site.gallery', compact('galleries'));
    }
}
