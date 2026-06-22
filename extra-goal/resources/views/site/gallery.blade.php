@extends('layouts.app')
@section('title', 'ألبومات الصور | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => 'صور', 'title' => 'ألبومات الصور'])
<section class="section"><div class="container"><div class="gallery-grid">
  @foreach($galleries as $g)
    @php $mod = $loop->index === 0 ? 'wide' : ($loop->index === 1 ? 'tall' : ($loop->index === 4 ? 'wide' : ($loop->index === 6 ? 'tall' : ''))); @endphp
    @include('partials.gallery-item', ['g' => $g, 'mod' => $mod])
  @endforeach
</div></div></section>
@endsection
