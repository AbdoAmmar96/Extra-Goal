@extends('layouts.app')
@section('title', $article->title . ' | اكسترا جول')
@section('meta', $article->excerpt)
@section('content')
@include('partials.page-head', ['crumb' => optional($article->category)->name ?? 'خبر', 'title' => ''])
<div class="container"><div class="article-wrap">
  <article class="article reveal">
    @if($article->category)<span class="a-cat {{ $article->category->badge_class }}">{{ $article->category->name }}</span>@endif
    <h1>{{ $article->title }}</h1>
    <div class="a-meta">
      <span><svg><use href="#i-clock"/></svg>{{ optional($article->published_at)->diffForHumans() }}</span>
      <span><svg><use href="#i-eye"/></svg>{{ number_format($article->views) }} مشاهدة</span>
      @if($article->category)<span><svg><use href="#i-ball"/></svg>القسم: {{ $article->category->name }}</span>@endif
    </div>
    <div class="a-hero"><div class="ph" @if($article->image_url) style="background-image:url('{{ $article->image_url }}')" @endif></div></div>
    <div class="article-body">{!! $article->body !!}</div>
    <div class="share-row"><span class="lbl">شارك:</span>
      <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><svg><use href="#i-fb"/></svg></a>
      <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener"><svg><use href="#i-tw"/></svg></a>
      <a href="https://wa.me/?text={{ urlencode($article->title.' '.url()->current()) }}" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg></a>
      <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><svg><use href="#i-tg"/></svg></a>
    </div>
    @if($related->count())
    <div style="margin-top:38px">
      <div class="sec-head"><h2 class="sec-title">أخبار ذات صلة</h2></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        @foreach($related as $a) @include('partials.list-card', ['a' => $a]) @endforeach
      </div>
    </div>
    @endif
  </article>
  @include('partials.sidebar')
</div></div>
@endsection
