<a href="{{ route('article.show', $a) }}" class="card reveal" data-cat="{{ optional($a->category)->key }}">
  <div class="thumb">
    @if($a->category)<span class="cat {{ $a->category->badge_class }}">{{ $a->category->name }}</span>@endif
    <div class="ph" @if($a->image_url) style="background-image:url('{{ $a->image_url }}')" @endif></div>
  </div>
  <div class="body">
    <h3>{{ $a->title }}</h3>
    @if($a->excerpt)<p class="excerpt">{{ $a->excerpt }}</p>@endif
    <div class="foot">
      <span class="l"><svg><use href="#i-clock"/></svg>{{ optional($a->published_at)->diffForHumans() }}</span>
      <span class="l"><svg><use href="#i-eye"/></svg>{{ number_format($a->views) }}</span>
    </div>
  </div>
</a>
