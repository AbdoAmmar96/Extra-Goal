<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class NewsController extends Controller
{
    public function index()
    {
        $articles   = Article::published()->with('category')->latest('published_at')->take(18)->get();
        $categories = Category::orderBy('order')->get();
        return view('site.news', [
            'articles' => $articles, 'categories' => $categories,
            'heading' => 'آخر الأخبار', 'crumb' => 'الأخبار', 'activeKey' => null,
        ]);
    }

    public function category(string $key)
    {
        $category = Category::where('key', $key)->firstOrFail();
        $articles = $category->articles()->published()->with('category')->latest('published_at')->take(18)->get();
        return view('site.news', [
            'articles' => $articles, 'categories' => Category::orderBy('order')->get(),
            'heading' => $category->name, 'crumb' => $category->name, 'activeKey' => $key,
        ]);
    }

    public function show(Article $article)
    {
        abort_unless($article->status === 'published', 404);
        $article->increment('views');

        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->latest('published_at')->take(4)->get();

        if ($related->count() < 4) {
            $related = Article::published()->where('id', '!=', $article->id)
                ->latest('published_at')->take(4)->get();
        }

        return view('site.article', compact('article', 'related'));
    }
}
