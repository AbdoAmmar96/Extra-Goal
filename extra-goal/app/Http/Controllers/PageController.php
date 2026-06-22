<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function about()
    {
        $page = Page::where('key', 'about')->firstOrFail();
        return view('site.page', compact('page'));
    }

    public function show(string $key)
    {
        $page = Page::where('key', $key)->firstOrFail();
        return view('site.page', compact('page'));
    }
}
