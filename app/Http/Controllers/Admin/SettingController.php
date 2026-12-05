<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (SiteSetting::whereNotIn('group', ['system', 'scripts'])->get() as $setting) {
            $rules[$setting->key] = ['sometimes', 'nullable', 'string', 'max:20000'];
            if (str_ends_with($setting->key, '_url')) {
                $rules[$setting->key][] = function ($attribute, $value, $fail) {
                    if ($value && \App\Services\Website::url($value) === '#' && $value !== '#') $fail('Use a local path or an http/https link.');
                };
            }
        }
        $inputs = $request->validate($rules);

        foreach ($inputs as $key => $value) {
            $existing = SiteSetting::where('key', $key)->first();
            $group = $existing ? $existing->group : 'general';
            $type = $existing ? $existing->type : 'text';

            SiteSetting::set($key, $value, $group, $type);
        }

        SiteSetting::clearCache();
        AuditLog::record('settings_updated', 'Updated global site settings.');

        return back()->with('success', 'Website settings have been saved and applied.');
    }
}
