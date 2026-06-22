<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول — اكسترا جول</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800;900&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@include('partials.sprite')
<div class="login-wrap"><div class="login-card">
  <div class="lg"><span class="mk"><svg><use href="#i-ball"/></svg></span><h1>اكسترا<span> جول</span></h1><span class="sub">لوحة تحكم الموقع</span></div>
  @if($errors->any())<div class="login-err">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <div class="field"><label>البريد الإلكتروني</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div class="field"><label>كلمة المرور</label><input type="password" name="password" required></div>
    <label class="toggle" style="margin-bottom:18px"><input type="checkbox" name="remember"><span class="track"></span><span style="font-size:13.5px;color:var(--text-2)">تذكّرني</span></label>
    <button class="btn btn-gold" type="submit">دخول</button>
  </form>
</div></div>
</body>
</html>
