@extends('admin.layout')
@section('title', 'لوحة التحكم')
@section('content')
<div class="stats">
  @foreach($stats as $s)
    <a href="{{ route('admin.resource.index', $s['res']) }}" class="stat">
      <span class="ic"><svg><use href="#{{ $s['icon'] }}"/></svg></span>
      <span><span class="n">{{ number_format($s['count']) }}</span><span class="l">{{ $s['label'] }}</span></span>
    </a>
  @endforeach
</div>

<div class="panel">
  <div class="panel-head"><span>أحدث الأخبار</span><a href="{{ route('admin.resource.create','articles') }}" class="btn btn-gold btn-sm">+ إضافة خبر</a></div>
  <div class="table-wrap"><table class="tbl">
    <thead><tr><th>العنوان</th><th>التصنيف</th><th>المشاهدات</th><th>النشر</th><th></th></tr></thead>
    <tbody>
      @forelse($recent as $a)
        <tr>
          <td class="cell-title">{{ $a->title }}</td>
          <td>@if($a->category)<span class="badge">{{ $a->category->name }}</span>@endif</td>
          <td>{{ number_format($a->views) }}</td>
          <td>{{ optional($a->published_at)->format('Y-m-d') }}</td>
          <td class="row-actions"><a href="{{ route('admin.resource.edit', ['articles', $a->id]) }}" class="btn btn-ghost btn-sm">تعديل</a></td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-3)">لا توجد أخبار بعد.</td></tr>
      @endforelse
    </tbody>
  </table></div>
</div>
@endsection
