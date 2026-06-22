<a href="#" class="info-card reveal">
  <div class="top"><div class="ph" @if($i->image_url) style="background-image:url('{{ $i->image_url }}')" @endif></div></div>
  <div class="ic-body"><h3>{{ $i->title }}</h3><div class="foot"><span>{{ optional($i->published_at)->diffForHumans() }}</span></div></div>
</a>
