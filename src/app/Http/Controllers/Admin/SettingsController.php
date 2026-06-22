<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private array $text = ['site_title','tagline','contact_email','phone','address','facebook','twitter','instagram','youtube','tiktok','play_store','app_store','footer_credit'];
    private array $bool = ['breaking_enabled','ads_enabled'];

    public function edit()
    {
        $values = Setting::all()->pluck('value', 'key');
        return view('admin.settings', compact('values'));
    }

    public function update(Request $request)
    {
        foreach ($this->text as $k) {
            Setting::put($k, (string) $request->input($k, ''));
        }
        foreach ($this->bool as $k) {
            Setting::put($k, $request->boolean($k));
        }
        return back()->with('ok', 'تم حفظ الإعدادات بنجاح');
    }
}
