<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Article, Video, Gallery, Infographic, League, Subscriber, Poll};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'الأخبار', 'count' => Article::count(), 'icon' => 'i-ball', 'res' => 'articles'],
            ['label' => 'الفيديوهات', 'count' => Video::count(), 'icon' => 'i-play', 'res' => 'videos'],
            ['label' => 'ألبومات الصور', 'count' => Gallery::count(), 'icon' => 'i-grid', 'res' => 'galleries'],
            ['label' => 'إنفوجرافيك', 'count' => Infographic::count(), 'icon' => 'i-chart', 'res' => 'infographics'],
            ['label' => 'الدوريات', 'count' => League::count(), 'icon' => 'i-trophy', 'res' => 'leagues'],
            ['label' => 'المشتركون', 'count' => Subscriber::count(), 'icon' => 'i-mail', 'res' => 'subscribers'],
        ];
        $recent = Article::with('category')->latest('id')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
