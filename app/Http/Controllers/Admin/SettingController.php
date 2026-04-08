<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except(['_token', 'hero_image']) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->move(public_image_path('brand'), 'hero_banner.png');
            Setting::updateOrCreate(['key' => 'hero_image'], ['value' => 'brand/hero_banner.png']);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}

// Helper function in case it's not defined
if (!function_exists('public_image_path')) {
    function public_image_path($path = '') {
        return public_path('images' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}
