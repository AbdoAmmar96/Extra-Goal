@php($big = $big ?? false)
<a href="{{ $v->url ?: '#' }}" class="video-card {{ $big ? 'big' : '' }} reveal" @if($v->url && $v->url !== '#') target="_blank" rel="noopener" @endif>
  <div class="ph" @if($v->thumbnail_url) style="background-image:url('{{ $v->thumbnail_url }}')" @endif></div>
  <div class="overlay"></div>
  <span class="play-btn"><svg><use href="#i-play"/></svg></span>
  @if($v->duration)<span class="dur">{{ $v->duration }}</span>@endif
  <div class="vc"><span class="vtag">{{ $v->category_label }}</span><h3>{{ $v->title }}</h3></div>
</a>
