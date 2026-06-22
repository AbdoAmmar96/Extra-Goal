@php($mod = $mod ?? '')
<a href="#" class="gal-item {{ $mod }} reveal">
  <div class="ph" @if($g->cover_url) style="background-image:url('{{ $g->cover_url }}')" @endif></div>
  <div class="overlay"></div>
  <div class="gc"><h3>{{ $g->title }}</h3><span class="ct"><svg><use href="#i-grid"/></svg>{{ $g->photos_count }} صورة</span></div>
</a>
