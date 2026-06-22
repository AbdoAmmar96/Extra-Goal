@extends('layouts.app')
@section('title', $page->title . ' | اكسترا جول')
@section('meta', $page->meta_description)
@section('content')
@include('partials.page-head', ['crumb' => $page->title, 'title' => $page->title])
<section class="section"><div class="container" style="max-width:880px">
  <div class="article-body reveal">{!! $page->body !!}</div>
  @if($page->key === 'about')
  <div class="sec-head" style="margin-top:40px"><h2 class="sec-title">تواصل معنا</h2></div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px" class="contact-grid">
    <div class="widget" style="padding:24px;text-align:center"><svg style="width:30px;height:30px;color:var(--gold);margin-bottom:10px"><use href="#i-mail"/></svg><h3 style="font-size:16px;margin-bottom:6px">البريد الإلكتروني</h3><p style="color:var(--text-2);font-size:14px">{{ $S['contact_email'] ?? 'info@extragoal.com' }}</p></div>
    <div class="widget" style="padding:24px;text-align:center"><svg style="width:30px;height:30px;color:var(--gold);margin-bottom:10px"><use href="#i-phone"/></svg><h3 style="font-size:16px;margin-bottom:6px">الهاتف</h3><p style="color:var(--text-2);font-size:14px">{{ $S['phone'] ?: 'للإعلان والتعاون التجاري' }}</p></div>
    <div class="widget" style="padding:24px;text-align:center"><svg style="width:30px;height:30px;color:var(--gold);margin-bottom:10px"><use href="#i-loc"/></svg><h3 style="font-size:16px;margin-bottom:6px">العنوان</h3><p style="color:var(--text-2);font-size:14px">{{ $S['address'] ?? 'القاهرة، مصر' }}</p></div>
  </div>
  @endif
</div></section>
@endsection
