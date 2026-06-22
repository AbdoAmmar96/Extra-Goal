<?php

namespace App\Http\Controllers;

use App\Models\Infographic;

class InfographicController extends Controller
{
    public function index()
    {
        $infographics = Infographic::latest('published_at')->get();
        return view('site.infographics', compact('infographics'));
    }
}
