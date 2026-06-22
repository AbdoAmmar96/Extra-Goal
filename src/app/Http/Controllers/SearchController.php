<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Article::published()->with('category')
            ->where('title', 'like', "%{$q}%")
            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"))
            ->latest('published_at')->take(8)->get()
            ->map(fn ($a) => [
                'title'    => $a->title,
                'category' => optional($a->category)->name ?? 'خبر',
                'color'    => optional($a->category)->color ?? '#d4af37',
                'text'     => '#fff',
                'url'      => route('article.show', $a),
            ]);

        return response()->json($results);
    }
}
