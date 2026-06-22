@extends('layouts.app')
@section('title', 'مباريات اليوم | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => 'مباريات', 'title' => 'مباريات اليوم'])
<section class="section" data-tabs><div class="container">
  <div class="match-tabs" style="margin-bottom:26px">
    <button class="match-tab" data-tab="yest">أمس</button>
    <button class="match-tab active" data-tab="today">اليوم</button>
    <button class="match-tab" data-tab="tom">غدًا</button>
  </div>
  @foreach(['today'=>$days['today'],'yest'=>$days['yesterday'],'tom'=>$days['tomorrow']] as $key => $list)
    <div data-panel="{{ $key }}" @if($key!=='today') style="display:none" @endif>
      <div style="display:flex;flex-wrap:wrap;gap:14px">
        @forelse($list as $f) @include('partials.match-card', ['f' => $f, 'wide' => true]) @empty
          <p style="color:var(--text-3)">لا توجد مباريات في هذا اليوم.</p>
        @endforelse
      </div>
    </div>
  @endforeach
</div></section>
@endsection
