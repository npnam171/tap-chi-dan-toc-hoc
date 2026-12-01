<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'footer_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'ad_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'ad_url' => ['nullable', 'url', 'max:255'],
            'show_ad' => ['nullable', 'boolean'],
            'remove_ad_image' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string', 'max:500'],
            'hotline' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'show_address' => ['nullable', 'boolean'],
            'show_hotline' => ['nullable', 'boolean'],
            'show_email' => ['nullable', 'boolean'],
            'about_content' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'site_name' => 'Tên tạp chí',
            'footer_cover' => 'Ảnh bìa tạp chí',
            'ad_image' => 'Ảnh quảng cáo',
            'ad_url' => 'Link quảng cáo',
            'address' => 'Địa chỉ',
            'hotline' => 'Hotline',
            'email' => 'Email',
            'facebook_url' => 'Link Facebook',
            'twitter_url' => 'Link Twitter / X',
            'instagram_url' => 'Link Instagram',
            'youtube_url' => 'Link YouTube',
            'tiktok_url' => 'Link TikTok',
            'about_content' => 'Nội dung giới thiệu',
        ];
    }
}
