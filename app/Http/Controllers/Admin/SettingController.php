<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $activeTab = $request->get('tab', 'homepage');

        $settingsByGroup = SiteSetting::orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('settingsByGroup', 'activeTab'));
    }

    public function update(Request $request): RedirectResponse
    {
        $tab = $request->input('tab', 'homepage');
        $settings = SiteSetting::all()->keyBy('key');

        $inputs = $request->input('settings', []);
        foreach ($inputs as $key => $value) {
            if (! $settings->has($key)) {
                continue;
            }
            $setting = $settings->get($key);
            if ($setting->type === 'image') {
                // Allow pasting an external URL or keeping current value unless file uploaded
                if (is_string($value) && trim($value) !== '') {
                    $setting->update(['value' => trim($value)]);
                }
                continue;
            }
            $setting->update(['value' => is_string($value) ? trim($value) : $value]);
        }

        $files = $request->file('setting_files', []);
        foreach ($files as $key => $file) {
            if (! $file || ! $settings->has($key)) {
                continue;
            }
            $setting = $settings->get($key);
            $old = $setting->value;
            if ($old && ! str_starts_with($old, 'http') && ! str_starts_with($old, 'images/')) {
                Storage::disk('public')->delete($old);
            }
            $path = $file->store('settings', 'public');
            $setting->update(['value' => $path]);
        }

        // Handle clearing optional image fields if requested
        foreach ($request->input('clear_images', []) as $key) {
            if (! $settings->has($key)) {
                continue;
            }
            $setting = $settings->get($key);
            $old = $setting->value;
            if ($old && ! str_starts_with($old, 'http') && ! str_starts_with($old, 'images/')) {
                Storage::disk('public')->delete($old);
            }
            $setting->update(['value' => '']);
        }

        Cache::forget(SiteSetting::CACHE_KEY);

        return redirect()->route('admin.settings.index', ['tab' => $tab])
            ->with('success', 'Site settings saved and published live.');
    }
}
