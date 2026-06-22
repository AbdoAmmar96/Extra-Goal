<a href="{{ route('article.show', $a) }}" class="list-card reveal">
  <div class="thumb"><div class="ph" @if($a->image_url) style="background-image:url('{{ $a->image_url }}')" @endif></div></div>
  <div class="body"><h3>{{ $a->title }}</h3><div class="foot"><span>{{ optional($a->published_at)->diffForHumans() }}</span></div></div>
</a>
