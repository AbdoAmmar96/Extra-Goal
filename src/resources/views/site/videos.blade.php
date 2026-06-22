@extends('layouts.app')
@section('title', 'فيديوهات كرة القدم | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => 'فيديوهات', 'title' => 'فيديوهات'])
<section class="section" data-tabs><div class="container">
  <div class="match-tabs" style="margin-bottom:26px">
    <button class="match-tab active" data-tab="all">الكل</button>
    <button class="match-tab" data-tab="goals">أهداف</button>
    <button class="match-tab" data-tab="docs">وثائقيات</button>
    <button class="match-tab" data-tab="interviews">لقاءات</button>
  </div>
  @foreach(['all'=>$all,'goals'=>$goals,'docs'=>$docs,'interviews'=>$interviews] as $key => $list)
    <div data-panel="{{ $key }}" @if($key!=='all') style="display:none" @endif>
      <div class="video-grid">
        @forelse($list as $v) @include('partials.video-card', ['v' => $v, 'big' => $loop->first]) @empty
          <p style="color:var(--text-3)">لا توجد فيديوهات في هذا القسم.</p>
        @endforelse
      </div>
    </div>
  @endforeach
</div></section>
@endsection
