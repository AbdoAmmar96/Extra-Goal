<?php

namespace App\Http\Controllers;

use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        $all        = Video::latest('published_at')->take(8)->get();
        $goals      = Video::where('category', 'goals')->latest('published_at')->get();
        $docs       = Video::where('category', 'docs')->latest('published_at')->get();
        $interviews = Video::where('category', 'interviews')->latest('published_at')->get();
        return view('site.videos', compact('all', 'goals', 'docs', 'interviews'));
    }
}
