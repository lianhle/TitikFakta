<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:1000',
            'site_tagline' => 'nullable|string|max:1000',
            'site_email' => 'nullable|email|max:1000',
            'site_phone' => 'nullable|string|max:1000',
            'site_address' => 'nullable|string|max:1000',
            'seo_description' => 'nullable|string|max:1000',
            'seo_keywords' => 'nullable|string|max:1000',
            'articles_per_page' => 'nullable|integer|min:1',
            'breaking_active' => 'nullable|boolean',
        ]);

        $settings = [
            'site_name' => 'general',
            'site_tagline' => 'general',
            'site_email' => 'general',
            'site_phone' => 'general',
            'site_address' => 'general',
            'seo_description' => 'seo',
            'seo_keywords' => 'seo',
            'articles_per_page' => 'content',
            'breaking_active' => 'content',
        ];

        $validated['breaking_active'] = $request->boolean('breaking_active') ? '1' : '0';

        foreach ($settings as $key => $group) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => (string) ($validated[$key] ?? ''),
                    'group' => $group,
                ]
            );
        }

        Cache::forget('global_settings');

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
