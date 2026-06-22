@extends('admin.layout')
@section('title', ($item->exists ? 'تعديل' : 'إضافة') . ' ' . $cfg['singular'])
@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource) }}" enctype="multipart/form-data">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="form-card">
    <div class="form-grid">
      @foreach($cfg['fields'] as $field)
        @include('admin.partials.field', ['field' => $field, 'item' => $item, 'options' => $options])
      @endforeach
    </div>
    <div class="form-actions">
      <button class="btn btn-gold" type="submit">{{ $item->exists ? 'حفظ التعديلات' : 'إضافة' }}</button>
      <a href="{{ route('admin.resource.index', $resource) }}" class="btn btn-ghost">إلغاء</a>
    </div>
  </div>
</form>
@endsection
