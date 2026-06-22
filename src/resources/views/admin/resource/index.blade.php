@extends('admin.layout')
@section('title', $cfg['label'])
@section('content')
@php $labels = [
  'category' => ['goals'=>'أهداف','docs'=>'وثائقيات','interviews'=>'لقاءات'],
  'status'   => ['upcoming'=>'قادمة','live'=>'مباشر','finished'=>'انتهت','published'=>'منشور','draft'=>'مسودة'],
  'day'      => ['yesterday'=>'أمس','today'=>'اليوم','tomorrow'=>'غدًا'],
]; @endphp
<div class="panel">
  <div class="panel-head"><span>{{ $cfg['label'] }} <span style="color:var(--text-3);font-weight:600;font-size:14px">({{ $items->total() }})</span></span>
    <a href="{{ route('admin.resource.create', $resource) }}" class="btn btn-gold btn-sm">+ إضافة {{ $cfg['singular'] }}</a>
  </div>
  <div class="table-wrap"><table class="tbl">
    <thead><tr>@foreach($cfg['columns'] as $col)<th>{{ $col['label'] }}</th>@endforeach<th></th></tr></thead>
    <tbody>
    @forelse($items as $item)
      <tr>
        @foreach($cfg['columns'] as $col)
          @php $val = data_get($item, $col['key']); @endphp
          <td>
            @if(!empty($col['image']))
              @php $src = $val ? (\Illuminate\Support\Str::startsWith($val,'http') ? $val : asset('storage/'.$val)) : null; @endphp
              <span class="thumb-sm" @if($src) style="background-image:url('{{ $src }}')" @endif></span>
            @elseif(!empty($col['bool']))
              @if($val)<span class="bool-y">✓ نعم</span>@else<span class="bool-n">—</span>@endif
            @elseif(!empty($col['date']))
              {{ $val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d H:i') : '—' }}
            @elseif(!empty($col['badge']))
              @php $disp = $labels[$col['key']][$val] ?? $val; @endphp
              @if($disp)<span class="badge">{{ $disp }}</span>@endif
            @elseif($col['key'] === 'color')
              <span class="swatch" style="background:{{ $val }}"></span> {{ $val }}
            @elseif($col['key']==='title' || \Illuminate\Support\Str::contains($col['key'],'name') || in_array($col['key'],['question','label','email']))
              <span class="cell-title">{{ \Illuminate\Support\Str::limit((string)$val, 60) }}</span>
            @else
              {{ is_numeric($val) ? number_format($val) : $val }}
            @endif
          </td>
        @endforeach
        <td class="row-actions">
          <a href="{{ route('admin.resource.edit', [$resource, $item->id]) }}" class="btn btn-ghost btn-sm">تعديل</a>
          <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('متأكد من الحذف؟')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit">حذف</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="{{ count($cfg['columns'])+1 }}" style="text-align:center;color:var(--text-3);padding:34px">لا توجد عناصر بعد. اضغط «إضافة {{ $cfg['singular'] }}» للبدء.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if($items->hasPages())
  <div class="pager">
    @if($items->onFirstPage())<span aria-disabled><span>السابق</span></span>@else<a href="{{ $items->previousPageUrl() }}">السابق</a>@endif
    <span class="active"><span>صفحة {{ $items->currentPage() }} من {{ $items->lastPage() }}</span></span>
    @if($items->hasMorePages())<a href="{{ $items->nextPageUrl() }}">التالي</a>@else<span aria-disabled><span>التالي</span></span>@endif
  </div>
  @endif
</div>
@endsection
