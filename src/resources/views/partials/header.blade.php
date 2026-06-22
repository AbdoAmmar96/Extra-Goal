@php($site = $S['site_title'] ?? 'اكسترا جول')
<div class="topbar"><div class="container">
  <div class="date"><svg><use href="#i-cal"/></svg><span>{{ \Illuminate\Support\Carbon::now()->translatedFormat('l') }} — تابع آخر الأخبار لحظة بلحظة</span></div>
  <div class="topbar-social">
    @if(!empty($S['facebook']))<a href="{{ $S['facebook'] }}" aria-label="فيسبوك"><svg><use href="#i-fb"/></svg></a>@endif
    @if(!empty($S['twitter']))<a href="{{ $S['twitter'] }}" aria-label="إكس"><svg><use href="#i-tw"/></svg></a>@endif
    @if(!empty($S['instagram']))<a href="{{ $S['instagram'] }}" aria-label="إنستجرام"><svg><use href="#i-ig"/></svg></a>@endif
    @if(!empty($S['youtube']))<a href="{{ $S['youtube'] }}" aria-label="يوتيوب"><svg><use href="#i-yt"/></svg></a>@endif
    @if(!empty($S['tiktok']))<a href="{{ $S['tiktok'] }}" aria-label="تيك توك"><svg><use href="#i-tt"/></svg></a>@endif
  </div>
</div></div>

<header class="site-header"><div class="container header-main">
  <a href="{{ route('home') }}" class="logo">
    <span class="logo-mark"><svg><use href="#i-ball"/></svg></span>
    <span class="logo-text"><span class="ar">اكسترا<span> جول</span></span><span class="en">EXTRA GOAL</span></span>
  </a>
  <div class="header-actions">
    <button class="icon-btn search-trigger" aria-label="بحث"><svg><use href="#i-search"/></svg></button>
    <button class="icon-btn theme-toggle" aria-label="تبديل الوضع"><svg class="sun"><use href="#i-sun"/></svg><svg class="moon"><use href="#i-moon"/></svg></button>
    <a href="{{ route('matches.index') }}" class="btn-live"><span class="dot"></span><span class="lbl">مباشر</span></a>
    <button class="icon-btn menu-toggle" aria-label="القائمة"><svg><use href="#i-menu"/></svg></button>
  </div>
</div></header>

<nav class="site-nav"><div class="container nav-inner">
  <div class="nav-item">
    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية <svg class="chev"><use href="#i-chev"/></svg></a>
    <div class="dropdown">
      @foreach($navCategories ?? [] as $c)
        <a href="{{ route('news.category', $c->key) }}"><span class="bul"></span>{{ $c->name }}</a>
      @endforeach
    </div>
  </div>
  <div class="nav-item"><a href="{{ route('news.index') }}" class="nav-link {{ request()->routeIs('news.*') || request()->routeIs('article.*') ? 'active' : '' }}">أخبار</a></div>
  <div class="nav-item">
    <a href="{{ route('videos.index') }}" class="nav-link {{ request()->routeIs('videos.*') ? 'active' : '' }}">فيديوهات <svg class="chev"><use href="#i-chev"/></svg></a>
    <div class="dropdown">
      <a href="{{ route('videos.index') }}#goals"><span class="bul"></span>أهداف</a>
      <a href="{{ route('videos.index') }}#docs"><span class="bul"></span>وثائقيات</a>
      <a href="{{ route('videos.index') }}#interviews"><span class="bul"></span>لقاءات</a>
    </div>
  </div>
  <div class="nav-item">
    <a href="{{ route('tournaments.index') }}" class="nav-link {{ request()->routeIs('tournaments.*') ? 'active' : '' }}">بطولات <svg class="chev"><use href="#i-chev"/></svg></a>
    <div class="dropdown">
      <a href="{{ route('tournaments.index') }}#egypt"><span class="bul"></span>دوري نايل المصري</a>
      <a href="{{ route('tournaments.index') }}#roshn"><span class="bul"></span>دوري روشن السعودي</a>
      <a href="{{ route('tournaments.index') }}#epl"><span class="bul"></span>الدوري الإنجليزي</a>
      <a href="{{ route('tournaments.index') }}#laliga"><span class="bul"></span>الدوري الإسباني</a>
      <a href="{{ route('tournaments.index') }}#seriea"><span class="bul"></span>الدوري الإيطالي</a>
      <a href="{{ route('tournaments.index') }}#bundesliga"><span class="bul"></span>الدوري الألماني</a>
    </div>
  </div>
  <div class="nav-item"><a href="{{ route('infographics.index') }}" class="nav-link {{ request()->routeIs('infographics.*') ? 'active' : '' }}">إنفوجرافيك</a></div>
  <div class="nav-item"><a href="{{ route('gallery.index') }}" class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">صور</a></div>
  <div class="nav-item"><a href="{{ route('matches.index') }}" class="nav-link {{ request()->routeIs('matches.*') ? 'active' : '' }}">مباريات</a></div>
</div></nav>

<div class="drawer" id="drawer"><div class="drawer-bg"></div><div class="drawer-panel">
  <div class="drawer-head"><span class="logo-text"><span class="ar">اكسترا<span style="color:var(--gold)"> جول</span></span></span><button class="icon-btn drawer-close"><svg><use href="#i-x"/></svg></button></div>
  <nav class="drawer-nav">
    <a href="{{ route('home') }}">الرئيسية</a>
    @foreach($navCategories ?? [] as $c)<a class="sub" href="{{ route('news.category',$c->key) }}">— {{ $c->name }}</a>@endforeach
    <a href="{{ route('news.index') }}">أخبار</a>
    <a href="{{ route('videos.index') }}">فيديوهات</a>
    <a href="{{ route('tournaments.index') }}">بطولات</a>
    <a href="{{ route('infographics.index') }}">إنفوجرافيك</a>
    <a href="{{ route('gallery.index') }}">صور</a>
    <a href="{{ route('matches.index') }}">مباريات</a>
    <a href="{{ route('about') }}">من نحن</a>
  </nav>
</div></div>
