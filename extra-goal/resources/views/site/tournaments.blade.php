@extends('layouts.app')
@section('title', 'البطولات والدوريات | اكسترا جول')
@section('content')
@include('partials.page-head', ['crumb' => 'البطولات', 'title' => 'البطولات والدوريات'])

<section class="section" style="padding-bottom:0"><div class="container">
  <div class="sec-head"><h2 class="sec-title">أهم الدوريات</h2></div>
  <div class="tourn-row">
    @foreach($leagues as $lg)
      <a href="#{{ $lg->key }}" class="tourn-card reveal"><span class="tourn-logo"><svg><use href="#i-trophy"/></svg></span><span class="nm">{{ $lg->name }}</span></a>
    @endforeach
  </div>
</div></section>

<section class="section" data-tabs><div class="container">
  <div class="match-tabs" style="margin-bottom:26px;flex-wrap:wrap">
    @foreach($leagues as $lg)<button class="match-tab {{ $loop->first ? 'active' : '' }}" data-tab="{{ $lg->key }}">{{ $lg->name }}</button>@endforeach
  </div>

  @foreach($leagues as $lg)
    @php $rows = $lg->standings->sortByDesc('points')->values(); $n = $rows->count(); @endphp
    <div data-panel="{{ $lg->key }}" @if(!$loop->first) style="display:none" @endif>
      <div class="content-grid">
        <div>
          <div class="sec-head"><h2 class="sec-title">ترتيب {{ $lg->name }}</h2><span class="sec-more" style="cursor:default">الجولة 18</span></div>
          <div class="table-wrap"><table class="standings">
            <thead><tr><th>#</th><th class="team-col">الفريق</th><th>لعب</th><th>فاز</th><th>تعادل</th><th>خسر</th><th class="hide-sm">آخر 5</th><th>نقاط</th></tr></thead>
            <tbody>
              @foreach($rows as $idx => $st)
                <tr class="{{ $idx < 4 ? 'qual' : ($idx === $n-1 ? 'releg' : '') }}">
                  <td class="pos">{{ $idx+1 }}</td>
                  <td class="team-col"><div class="team-cell"><span class="b" style="background:{{ optional($st->team)->color ?? '#1f4fb5' }}">{{ mb_substr(optional($st->team)->name,0,2) }}</span><span class="nm">{{ optional($st->team)->name }}</span></div></td>
                  <td>{{ $st->played }}</td><td>{{ $st->won }}</td><td>{{ $st->drawn }}</td><td>{{ $st->lost }}</td>
                  <td class="hide-sm"><span class="form">@foreach(explode(' ', $st->form ?? '') as $f)@if($f)<i class="{{ $f }}"></i>@endif @endforeach</span></td>
                  <td class="pts">{{ $st->points }}</td>
                </tr>
              @endforeach
            </tbody>
          </table></div>
          <div style="display:flex;gap:20px;margin-top:16px;flex-wrap:wrap;font-size:13px;color:var(--text-2);font-weight:600">
            <span style="display:inline-flex;align-items:center;gap:7px"><i style="width:12px;height:12px;border-radius:3px;background:var(--gold);display:inline-block"></i>مراكز البطولات القارية</span>
            <span style="display:inline-flex;align-items:center;gap:7px"><i style="width:12px;height:12px;border-radius:3px;background:var(--live);display:inline-block"></i>مراكز الهبوط</span>
          </div>
        </div>
        <aside class="sidebar">
          <div class="widget"><div class="widget-head"><svg><use href="#i-ball"/></svg>هدّافو الدوري</div><div class="widget-body"><ul class="mostread">
            @foreach($lg->scorers as $sc)
              <li><a href="#"><span class="rk">{{ $loop->iteration }}</span><span class="tx">{{ $sc->name }} <span style="color:var(--text-3);font-weight:600">— {{ $sc->team }}</span></span><span style="margin-inline-start:auto;font-family:var(--ff-head);font-weight:800;color:var(--gold)">{{ $sc->goals }}</span></a></li>
            @endforeach
          </ul></div></div>
          @if(($S['ads_enabled'] ?? false))<div class="ad-slot"><svg style="width:26px;height:26px;color:var(--gold);opacity:.7"><use href="#i-store"/></svg><span>مساحة إعلانية<br>300 × 250</span></div>@endif
        </aside>
      </div>
    </div>
  @endforeach
</div></section>
@endsection
