@extends('layouts.app')
@section('title', 'إنفوجرافيك كرة القدم | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => 'إنفوجرافيك', 'title' => 'إنفوجرافيك'])
<section class="section"><div class="container"><div class="info-grid">
  @foreach($infographics as $i) @include('partials.info-card', ['i' => $i]) @endforeach
</div></div></section>
@endsection
