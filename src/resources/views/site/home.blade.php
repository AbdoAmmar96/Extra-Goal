@extends('layouts.app')
@section('title', ($S['site_title'] ?? 'اكسترا جول') . ' | أخبار كرة القدم المصرية والعربية والعالمية')
@section('content')

@if(($S['breaking_enabled'] ?? true) && $breaking->count())
<div class="breaking">
  <div class="breaking-label"><span class="dot"></span>عاجل</div>
  <div class="breaking-track">
    @foreach($breaking as $b)
      <a href="{{ route('article.show', $b) }}" class="breaking-item {{ $loop->first ? 'show' : '' }}"><span class="time">{{ optional($b->published_at)->diffForHumans() }}</span>{{ $b->title }}</a>
    @endforeach
  </div>
</div>
@endif

<section class="match-strip" data-tabs><div class="container">
  <div class="match-tabs">
    <button class="match-tab" data-tab="live"><span class="ld"></span>مباشر</button>
    <button class="match-tab" data-tab="yest">أمس</button>
    <button class="match-tab active" data-tab="today">اليوم</button>
    <button class="match-tab" data-tab="tom">غدًا</button>
  </div>
  @foreach(['today'=>$strip['today'],'live'=>$strip['live'],'yest'=>$strip['yesterday'],'tom'=>$strip['tomorrow']] as $key => $list)
    <div data-panel="{{ $key }}" @if($key!=='today') style="display:none" @endif>
      <div class="match-row">
        @forelse($list as $f) @include('partials.match-card', ['f' => $f]) @empty
          <div style="color:var(--text-3);padding:14px">لا توجد مباريات في هذا اليوم.</div>
        @endforelse
      </div>
    </div>
  @endforeach
</div></section>

@if($featured)
<section class="section" style="padding-top:30px"><div class="container"><div class="hero-grid">
  <a href="{{ route('article.show', $featured) }}" class="hero-main reveal">
    <div class="ph" @if($featured->image_url) style="background-image:url('{{ $featured->image_url }}')" @endif></div>
    <div class="overlay"></div>
    <div class="hero-content">
      @if($featured->category)<span class="cat {{ $featured->category->badge_class }}" style="position:static;display:inline-block">{{ $featured->category->name }}</span>@endif
      <h1>{{ $featured->title }}</h1>
      <div class="meta">
        <span><svg><use href="#i-clock"/></svg>{{ optional($featured->published_at)->diffForHumans() }}</span>
        <span><svg><use href="#i-eye"/></svg>{{ number_format($featured->views) }} مشاهدة</span>
      </div>
    </div>
  </a>
  <div class="hero-side">
    @foreach($heroSide as $h)
      <a href="{{ route('article.show', $h) }}" class="hero-mini reveal">
        <div class="ph" @if($h->image_url) style="background-image:url('{{ $h->image_url }}')" @endif></div>
        <div class="overlay"></div>
        <div class="mc"><h3>{{ $h->title }}</h3><div class="t">{{ optional($h->published_at)->diffForHumans() }}</div></div>
      </a>
    @endforeach
  </div>
</div></div></section>
@endif

<section class="section" style="padding-top:0"><div class="container"><div class="content-grid">
  <div data-filter-group="#news-scope">
    <div class="sec-head"><h2 class="sec-title">آخر الأخبار</h2><a href="{{ route('news.index') }}" class="sec-more">كل الأخبار <svg><use href="#i-arrow"/></svg></a></div>
    <div class="chips" style="margin-bottom:22px">
      <button class="chip active" data-filter="all">الكل</button>
      @foreach($categories as $c)<button class="chip" data-filter="{{ $c->key }}">{{ $c->name }}</button>@endforeach
    </div>
    <div class="cards" id="news-scope">
      @foreach($latest as $a) @include('partials.card', ['a' => $a]) @endforeach
    </div>
    <div style="text-align:center;margin-top:28px"><a href="{{ route('news.index') }}" class="btn-gold" style="display:inline-block">عرض كل الأخبار</a></div>
  </div>
  @include('partials.sidebar')
</div></div></section>

<section class="section" style="background:var(--bg-soft);border-block:1px solid var(--line)"><div class="container">
  <div class="sec-head"><h2 class="sec-title">أهم البطولات</h2><a href="{{ route('tournaments.index') }}" class="sec-more">كل البطولات <svg><use href="#i-arrow"/></svg></a></div>
  <div class="tourn-row">
    @foreach($leagues as $lg)
      <a href="{{ route('tournaments.index') }}#{{ $lg->key }}" class="tourn-card reveal"><span class="tourn-logo"><svg><use href="#i-trophy"/></svg></span><span class="nm">{{ $lg->name }}</span></a>
    @endforeach
  </div>
</div></section>

@if($videos->count())
<section class="section"><div class="container">
  <div class="sec-head"><h2 class="sec-title">فيديوهات</h2><a href="{{ route('videos.index') }}" class="sec-more">كل الفيديوهات <svg><use href="#i-arrow"/></svg></a></div>
  <div class="video-grid">
    @foreach($videos as $v) @include('partials.video-card', ['v' => $v, 'big' => $loop->first]) @endforeach
  </div>
</div></section>
@endif

<section class="section" style="padding-top:0"><div class="container ig-split">
  <div>
    <div class="sec-head"><h2 class="sec-title">إنفوجرافيك</h2><a href="{{ route('infographics.index') }}" class="sec-more">المزيد <svg><use href="#i-arrow"/></svg></a></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
      @foreach($infographics as $i) @include('partials.info-card', ['i' => $i]) @endforeach
    </div>
  </div>
  <div>
    <div class="sec-head"><h2 class="sec-title">صور</h2><a href="{{ route('gallery.index') }}" class="sec-more">كل الألبومات <svg><use href="#i-arrow"/></svg></a></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;grid-auto-rows:158px">
      @foreach($galleries as $idx => $g) @include('partials.gallery-item', ['g' => $g, 'mod' => $idx === 0 ? 'tall' : '']) @endforeach
    </div>
  </div>
</div></section>
@endsection
