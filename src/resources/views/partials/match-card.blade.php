@php($wide = $wide ?? false)
<a href="{{ route('matches.index') }}" class="match-card" @if($wide) style="flex:1 1 320px" @endif>
  <div class="league"><span class="lg-dot"></span>{{ optional($f->league)->name }}</div>
  <div class="match-teams">
    <div class="mt-team"><span class="mt-badge" style="background:{{ optional($f->homeTeam)->color ?? '#1f4fb5' }}">{{ mb_substr(optional($f->homeTeam)->name, 0, 3) }}</span><span class="nm">{{ optional($f->homeTeam)->name }}</span></div>
    <div class="mt-score">
      @if($f->status === 'upcoming')<span class="vs">VS</span>@else{{ $f->home_score }} : {{ $f->away_score }}@endif
      <span class="st {{ $f->status_css }}">{{ $f->status_label }}</span>
    </div>
    <div class="mt-team"><span class="mt-badge" style="background:{{ optional($f->awayTeam)->color ?? '#1f4fb5' }}">{{ mb_substr(optional($f->awayTeam)->name, 0, 3) }}</span><span class="nm">{{ optional($f->awayTeam)->name }}</span></div>
  </div>
</a>
