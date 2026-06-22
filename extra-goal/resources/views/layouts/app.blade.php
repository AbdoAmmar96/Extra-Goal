<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', $S['site_title'] ?? 'اكسترا جول')</title>
<meta name="description" content="@yield('meta', $S['tagline'] ?? '')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800;900&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@include('partials.sprite')
@include('partials.header')
@yield('content')
@include('partials.footer')
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
