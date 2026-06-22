@extends('admin.layout')
@section('title', 'إعدادات الموقع')
@section('content')
@php $v = $values; @endphp
<form method="POST" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')

  <div class="form-card" style="margin-bottom:20px">
    <div class="panel-head" style="border:none;padding:0 0 16px">هوية الموقع</div>
    <div class="form-grid">
      <div class="field"><label>اسم الموقع</label><input type="text" name="site_title" value="{{ $v['site_title'] ?? '' }}"></div>
      <div class="field"><label>البريد للتواصل</label><input type="email" name="contact_email" value="{{ $v['contact_email'] ?? '' }}"></div>
      <div class="field full"><label>الوصف التعريفي</label><input type="text" name="tagline" value="{{ $v['tagline'] ?? '' }}"></div>
      <div class="field"><label>الهاتف</label><input type="text" name="phone" value="{{ $v['phone'] ?? '' }}"></div>
      <div class="field"><label>العنوان</label><input type="text" name="address" value="{{ $v['address'] ?? '' }}"></div>
    </div>
  </div>

  <div class="form-card" style="margin-bottom:20px">
    <div class="panel-head" style="border:none;padding:0 0 16px">روابط التواصل الاجتماعي</div>
    <div class="form-grid">
      <div class="field"><label>فيسبوك</label><input type="text" name="facebook" value="{{ $v['facebook'] ?? '' }}"></div>
      <div class="field"><label>إكس (تويتر)</label><input type="text" name="twitter" value="{{ $v['twitter'] ?? '' }}"></div>
      <div class="field"><label>إنستجرام</label><input type="text" name="instagram" value="{{ $v['instagram'] ?? '' }}"></div>
      <div class="field"><label>يوتيوب</label><input type="text" name="youtube" value="{{ $v['youtube'] ?? '' }}"></div>
      <div class="field"><label>تيك توك</label><input type="text" name="tiktok" value="{{ $v['tiktok'] ?? '' }}"></div>
    </div>
  </div>

  <div class="form-card" style="margin-bottom:20px">
    <div class="panel-head" style="border:none;padding:0 0 16px">التطبيق والخيارات</div>
    <div class="form-grid">
      <div class="field"><label>رابط Google Play</label><input type="text" name="play_store" value="{{ $v['play_store'] ?? '' }}"></div>
      <div class="field"><label>رابط App Store</label><input type="text" name="app_store" value="{{ $v['app_store'] ?? '' }}"></div>
      <div class="field full"><label>حقوق الفوتر</label><input type="text" name="footer_credit" value="{{ $v['footer_credit'] ?? '' }}"></div>
      <div class="field"><label class="toggle"><input type="checkbox" name="breaking_enabled" value="1" @checked($v['breaking_enabled'] ?? false)><span class="track"></span><span>تفعيل شريط الأخبار العاجلة</span></label></div>
      <div class="field"><label class="toggle"><input type="checkbox" name="ads_enabled" value="1" @checked($v['ads_enabled'] ?? false)><span class="track"></span><span>تفعيل المساحات الإعلانية</span></label></div>
    </div>
  </div>

  <div class="form-actions"><button class="btn btn-gold" type="submit">حفظ الإعدادات</button></div>
</form>
@endsection
