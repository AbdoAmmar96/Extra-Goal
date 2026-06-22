<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;
use App\Models\Article;
use App\Models\Poll;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        app()->setLocale('ar');
        \Carbon\Carbon::setLocale('ar');

        // Share site settings + nav categories with every view
        View::composer('*', function ($view) {
            if (! Schema::hasTable('settings')) {
                $view->with('S', collect());
                $view->with('navCategories', collect());
                return;
            }
            $view->with('S', Setting::all()->pluck('value', 'key'));
            if (Schema::hasTable('categories')) {
                $view->with('navCategories', Category::orderBy('order')->get());
            }
        });

        // Sidebar widgets (most read + active poll)
        View::composer('partials.sidebar', function ($view) {
            if (! Schema::hasTable('articles')) return;
            $view->with('mostRead', Article::published()->orderByDesc('views')->take(5)->get());
            $view->with('sidebarPoll', Poll::where('is_active', true)->with('options')->latest()->first());
        });
    }
}
