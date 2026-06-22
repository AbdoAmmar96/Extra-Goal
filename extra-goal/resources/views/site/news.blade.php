@extends('layouts.app')
@section('title', $heading . ' | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => $crumb, 'title' => $heading])
<section class="section"><div class="container"><div class="content-grid">
  <div data-filter-group="#news-scope">
    <div class="chips" style="margin-bottom:24px">
      <button class="chip {{ $activeKey ? '' : 'active' }}" data-filter="all">الكل</button>
      @foreach($categories as $c)
        <a href="{{ route('news.category', $c->key) }}" class="chip {{ $activeKey === $c->key ? 'active' : '' }}">{{ $c->name }}</a>
      @endforeach
    </div>
    <div class="cards" id="news-scope">
      @forelse($articles as $a) @include('partials.card', ['a' => $a]) @empty
        <p style="color:var(--text-3)">لا توجد أخبار بعد.</p>
      @endforelse
    </div>
  </div>
  @include('partials.sidebar')
</div></div></section>
@endsection
