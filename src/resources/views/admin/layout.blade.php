<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'لوحة التحكم') — اكسترا جول</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800;900&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
</head>
<body>
@include('partials.sprite')
@php $groups = config('admin.groups'); $resources = config('admin.resources'); $seg = request()->segment(2); @endphp
<div class="admin">
  <aside class="side" id="side">
    <div class="side-brand"><span class="mk"><svg><use href="#i-ball"/></svg></span><b>اكسترا<span> جول</span></b></div>
    <a href="{{ route('admin.dashboard') }}" class="nav {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><svg><use href="#i-grid"/></svg> لوحة التحكم</a>
    @foreach($groups as $group)
      <div class="side-group">{{ $group }}</div>
      @foreach($resources as $slug => $r)
        @if($r['group'] === $group)
          <a href="{{ route('admin.resource.index', $slug) }}" class="nav {{ $seg === $slug ? 'active' : '' }}"><svg><use href="#{{ $r['icon'] }}"/></svg> {{ $r['label'] }}</a>
        @endif
      @endforeach
    @endforeach
    <div class="side-group">الإعدادات</div>
    <a href="{{ route('admin.settings') }}" class="nav {{ $seg === 'settings' ? 'active' : '' }}"><svg><use href="#i-store"/></svg> إعدادات الموقع</a>
  </aside>

  <div class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px">
        <button class="menu-btn" onclick="document.getElementById('side').classList.toggle('open')"><svg><use href="#i-menu"/></svg></button>
        <h1>@yield('title', 'لوحة التحكم')</h1>
      </div>
      <div class="tb-actions">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost btn-sm"><svg><use href="#i-eye"/></svg> زيارة الموقع</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-ghost btn-sm" type="submit"><svg><use href="#i-x"/></svg> خروج</button></form>
      </div>
    </div>
    <div class="content">
      @if(session('ok'))<div class="flash"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg> {{ session('ok') }}</div>@endif
      @yield('content')
    </div>
  </div>
</div>
<script>
  tinymce.init({ selector: 'textarea.rich', directionality: 'rtl', language: 'ar', menubar: false, height: 300,
    plugins: 'lists link autolink', toolbar: 'undo redo | bold italic underline | bullist numlist | h2 h3 | link', skin: 'oxide-dark', content_css: 'dark' });
</script>
</body>
</html>
