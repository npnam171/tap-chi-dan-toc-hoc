<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const TEXT_KEYS = [
        'site_name', 'address', 'hotline', 'email',
        'ad_url', 'facebook_url', 'twitter_url', 'instagram_url', 'youtube_url', 'tiktok_url', 'about_content',
    ];

    /** Công tắc hiển thị thông tin liên hệ ở footer (mặc định tắt). */
    private const TOGGLE_KEYS = ['show_address', 'show_hotline', 'show_email', 'show_ad'];

    public function edit(): View
    {
        return view('admin.settings.edit', ['settings' => Setting::allCached()]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (self::TEXT_KEYS as $key) {
            Setting::put($key, $data[$key] ?? null);
        }

        foreach (self::TOGGLE_KEYS as $key) {
            Setting::put($key, $request->boolean($key) ? '1' : '0');
        }

        if ($request->hasFile('footer_cover')) {
            Media::delete(Setting::get('footer_cover'));
            Setting::put('footer_cover', $request->file('footer_cover')->store('uploads/settings', 'public'));
        }

        if ($request->boolean('remove_ad_image') && ! $request->hasFile('ad_image')) {
            Media::delete(Setting::get('ad_image'));
            Setting::put('ad_image', '');
        }

        if ($request->hasFile('ad_image')) {
            Media::delete(Setting::get('ad_image'));
            Setting::put('ad_image', $request->file('ad_image')->store('uploads/settings', 'public'));
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Đã lưu cấu hình website.');
    }
}
