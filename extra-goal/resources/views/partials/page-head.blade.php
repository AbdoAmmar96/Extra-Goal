@php $title = $title ?? ''; $crumb = $crumb ?? ''; @endphp
<section class="page-head"><div class="container">
  <div class="breadcrumb"><a href="{{ route('home') }}">الرئيسية</a><svg><use href="#i-chev"/></svg><span>{{ $crumb }}</span></div>
  @if($title)<h1>{{ $title }}</h1>@endif
</div></section>
