<section class="section" style="padding-top:10px"><div class="container">
  <div class="newsletter reveal"><h2>ابقَ على اطّلاع دائم</h2><p>اشترك في النشرة البريدية واستقبل أهم أخبار كرة القدم أولًا بأول على بريدك.</p>
    <div class="nl-form"><input type="email" placeholder="اكتب بريدك الإلكتروني هنا"><button class="btn-gold">اشتراك</button></div>
  </div>
</div></section>

<footer class="site-footer"><div class="container footer-top">
  <div class="footer-col footer-about">
    <a href="{{ route('home') }}" class="logo"><span class="logo-mark"><svg><use href="#i-ball"/></svg></span><span class="logo-text"><span class="ar" style="color:#fff">اكسترا<span> جول</span></span><span class="en">EXTRA GOAL</span></span></a>
    <p>{{ $S['tagline'] ?? 'وجهتك الأولى لأخبار كرة القدم المصرية والعربية والعالمية.' }}</p>
    <div class="footer-social">
      <a href="{{ $S['facebook'] ?? '#' }}"><svg><use href="#i-fb"/></svg></a>
      <a href="{{ $S['twitter'] ?? '#' }}"><svg><use href="#i-tw"/></svg></a>
      <a href="{{ $S['instagram'] ?? '#' }}"><svg><use href="#i-ig"/></svg></a>
      <a href="{{ $S['youtube'] ?? '#' }}"><svg><use href="#i-yt"/></svg></a>
      <a href="{{ $S['tiktok'] ?? '#' }}"><svg><use href="#i-tt"/></svg></a>
    </div>
  </div>
  <div class="footer-col"><h4>أقسام الموقع</h4><ul>
    <li><a href="{{ route('news.index') }}">أخبار</a></li><li><a href="{{ route('videos.index') }}">فيديوهات</a></li>
    <li><a href="{{ route('tournaments.index') }}">بطولات</a></li><li><a href="{{ route('matches.index') }}">مباريات اليوم</a></li>
    <li><a href="{{ route('infographics.index') }}">إنفوجرافيك</a></li></ul></div>
  <div class="footer-col"><h4>كرة القدم</h4><ul>
    @foreach($navCategories ?? [] as $c)<li><a href="{{ route('news.category',$c->key) }}">{{ $c->name }}</a></li>@endforeach
    <li><a href="{{ route('about') }}">من نحن</a></li></ul></div>
  <div class="footer-col"><h4>حمّل التطبيق</h4><div class="app-badges">
    <a href="{{ $S['play_store'] ?? '#' }}" class="app-badge"><svg><use href="#i-play"/></svg><span class="ab"><small>متوفر على</small><b>Google Play</b></span></a>
    <a href="{{ $S['app_store'] ?? '#' }}" class="app-badge"><svg><use href="#i-store"/></svg><span class="ab"><small>حمّله من</small><b>App Store</b></span></a>
  </div></div>
</div>
<div class="footer-bottom"><div class="container">
  <p>© {{ date('Y') }} {{ $S['site_title'] ?? 'اكسترا جول' }}. جميع الحقوق محفوظة — تطوير <a href="#">{{ $S['footer_credit'] ?? 'شركة شريك الأعمال لتقنية المعلومات' }}</a></p>
</div></div></footer>

<div class="search-overlay" id="search"><div class="search-box">
  <button class="search-close" aria-label="إغلاق"><svg><use href="#i-x"/></svg></button>
  <input type="text" placeholder="ابحث عن خبر، لاعب، فريق، بطولة...">
  <p class="hint">اكتب للبحث الفوري · Esc للإغلاق</p>
  <div class="search-results" id="searchResults"></div>
</div></div>
