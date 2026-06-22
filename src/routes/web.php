<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InfographicController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\SubscriberController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/category/{key}', [NewsController::class, 'category'])->name('news.category');
Route::get('/news/{article}', [NewsController::class, 'show'])->name('article.show');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/infographics', [InfographicController::class, 'index'])->name('infographics.index');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/page/{key}', [PageController::class, 'show'])->name('page.show');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::post('/poll/{option}/vote', [PollController::class, 'vote'])->name('poll.vote');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');

/*
|--------------------------------------------------------------------------
| لوحة التحكم (Blade مخصّصة — بدون Filament)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;

Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('settings', [SettingsController::class, 'edit'])->name('settings');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        $slugs = implode('|', array_keys(config('admin.resources')));
        Route::get('{resource}', [ResourceController::class, 'index'])->name('resource.index')->where('resource', $slugs);
        Route::get('{resource}/create', [ResourceController::class, 'create'])->name('resource.create')->where('resource', $slugs);
        Route::post('{resource}', [ResourceController::class, 'store'])->name('resource.store')->where('resource', $slugs);
        Route::get('{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resource.edit')->where('resource', $slugs);
        Route::put('{resource}/{id}', [ResourceController::class, 'update'])->name('resource.update')->where('resource', $slugs);
        Route::delete('{resource}/{id}', [ResourceController::class, 'destroy'])->name('resource.destroy')->where('resource', $slugs);
    });
});
