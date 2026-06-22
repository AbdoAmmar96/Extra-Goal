<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category, League, Video, Infographic, Gallery, Poll, Fixture};

class HomeController extends Controller
{
    public function index()
    {
        $featured = Article::published()->featured()->latest('published_at')->first()
            ?? Article::published()->latest('published_at')->first();

        $heroSide = Article::published()
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->latest('published_at')->take(2)->get();

        $breaking = Article::published()->breaking()->latest('published_at')->take(5)->get();
        $latest   = Article::published()->with('category')->latest('published_at')->take(6)->get();

        $categories   = Category::orderBy('order')->get();
        $leagues      = League::orderBy('order')->get();
        $videos       = Video::latest('published_at')->take(5)->get();
        $infographics = Infographic::latest('published_at')->take(2)->get();
        $galleries    = Gallery::latest('published_at')->take(3)->get();
        $poll         = Poll::where('is_active', true)->with('options')->latest()->first();

        $strip = [
            'today'     => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'today')->get(),
            'live'      => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('status', 'live')->get(),
            'yesterday' => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'yesterday')->get(),
            'tomorrow'  => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'tomorrow')->get(),
        ];

        return view('site.home', compact('featured', 'heroSide', 'breaking', 'latest', 'categories', 'leagues', 'videos', 'infographics', 'galleries', 'poll', 'strip'));
    }
}
