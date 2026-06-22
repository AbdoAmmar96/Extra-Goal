@php
  $name = $field['name'];
  $type = $field['type'] ?? 'text';
  $full = !empty($field['full']);
  $val  = old($name, data_get($item, $name));
@endphp
<div class="field {{ $full ? 'full' : '' }}">
  <label>{{ $field['label'] }}@if(!empty($field['required'])) <span style="color:var(--live)">*</span>@endif</label>
  @switch($type)
    @case('textarea')
      <textarea name="{{ $name }}">{{ $val }}</textarea>
      @break
    @case('richtext')
      <textarea class="rich" name="{{ $name }}">{{ $val }}</textarea>
      @break
    @case('select')
      <select name="{{ $name }}">
        <option value="">— اختر —</option>
        @foreach(($options[$name] ?? []) as $k => $lbl)
          <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $lbl }}</option>
        @endforeach
      </select>
      @break
    @case('toggle')
      <label class="toggle"><input type="checkbox" name="{{ $name }}" value="1" @checked($val)><span class="track"></span></label>
      @break
    @case('number')
      <input type="number" step="any" name="{{ $name }}" value="{{ $val }}">
      @break
    @case('email')
      <input type="email" name="{{ $name }}" value="{{ $val }}">
      @break
    @case('color')
      <input type="color" name="{{ $name }}" value="{{ $val ?: '#d4af37' }}">
      @break
    @case('datetime')
      <input type="datetime-local" name="{{ $name }}" value="{{ $val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d\TH:i') : '' }}">
      @break
    @case('image')
      @php $src = $val ? (\Illuminate\Support\Str::startsWith($val,'http') ? $val : asset('storage/'.$val)) : null; @endphp
      @if($src)<div class="img-preview"><img src="{{ $src }}" alt=""></div>@endif
      <input class="file-input" type="file" name="{{ $name }}" accept="image/*">
      <span class="hint">اترك الحقل فارغًا للإبقاء على الصورة الحالية.</span>
      @break
    @case('images')
      @php $imgs = is_array($val) ? $val : []; @endphp
      @if(count($imgs))<div class="img-preview">@foreach($imgs as $im)<img src="{{ \Illuminate\Support\Str::startsWith($im,'http') ? $im : asset('storage/'.$im) }}" alt="">@endforeach</div>@endif
      <input class="file-input" type="file" name="{{ $name }}[]" accept="image/*" multiple>
      <span class="hint">اختر عدة صور. اتركه فارغًا للإبقاء على الصور الحالية.</span>
      @break
    @default
      <input type="text" name="{{ $name }}" value="{{ $val }}">
  @endswitch
  @if(!empty($field['hint']) && !in_array($type, ['image','images']))<span class="hint">{{ $field['hint'] }}</span>@endif
  @error($name)<span class="err">{{ $message }}</span>@enderror
</div>
