<aside class="sidebar">
  <div class="widget"><div class="widget-head"><svg><use href="#i-fire"/></svg>الأكثر قراءة</div><div class="widget-body"><ul class="mostread">
    @foreach(($mostRead ?? collect()) as $i => $a)
      <li><a href="{{ route('article.show', $a) }}"><span class="rk">{{ $i+1 }}</span><span class="tx">{{ $a->title }}</span></a></li>
    @endforeach
  </ul></div></div>

  @if(!empty($sidebarPoll))
  <div class="widget poll"><div class="widget-head"><svg><use href="#i-chart"/></svg>استطلاع رأي</div><div class="widget-body">
    <div class="poll-q">{{ $sidebarPoll->question }}</div>
    <div class="poll-opt">
      @foreach($sidebarPoll->options as $o)
        <button data-option="{{ $o->id }}" data-pct="{{ $o->percent() }}"><span class="fill"></span><span class="lab"><span>{{ $o->label }}</span><span class="pct"></span></span></button>
      @endforeach
    </div>
  </div></div>
  @endif

  @if(($S['ads_enabled'] ?? false))
  <div class="ad-slot"><svg style="width:26px;height:26px;color:var(--gold);opacity:.7"><use href="#i-store"/></svg><span>مساحة إعلانية<br>300 × 250</span></div>
  @endif
</aside>
