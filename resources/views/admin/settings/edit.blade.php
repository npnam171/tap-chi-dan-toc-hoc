@extends('admin.layouts.app')

@section('title', 'Cấu hình website')

@section('content')

@php
    $coverUrl = ! empty($settings['footer_cover']) ? \App\Support\Media::url($settings['footer_cover']) : null;
@endphp

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
      x-data="imagePreview(@js($coverUrl))" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @method('PUT')

    <div class="space-y-5 lg:col-span-2">
        <section class="space-y-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="text-sm font-bold text-stone-900">Thông tin chung &amp; liên hệ</h2>

            <div>
                <label for="site_name" class="form-label">Tên tạp chí <span class="text-red-600">*</span></label>
                <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required maxlength="255" class="form-input">
                <p class="mt-1 text-xs text-stone-500">Dùng “&amp;” để ngắt dòng logo: “DÂN TỘC HỌC &amp; TÔN GIÁO HỌC”.</p>
                @error('site_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="address" class="form-label">Địa chỉ tòa soạn</label>
                <input id="address" name="address" type="text" value="{{ old('address', $settings['address'] ?? '') }}" maxlength="500" class="form-input">
                @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-stone-600">
                    <input type="hidden" name="show_address" value="0">
                    <input type="checkbox" name="show_address" value="1" @checked(old('show_address', $settings['show_address'] ?? '0') == '1') class="rounded border-stone-300">
                    Hiển thị địa chỉ ở chân trang
                </label>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="hotline" class="form-label">Hotline</label>
                    <input id="hotline" name="hotline" type="text" value="{{ old('hotline', $settings['hotline'] ?? '') }}" maxlength="50" class="form-input">
                    @error('hotline')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-stone-600">
                        <input type="hidden" name="show_hotline" value="0">
                        <input type="checkbox" name="show_hotline" value="1" @checked(old('show_hotline', $settings['show_hotline'] ?? '0') == '1') class="rounded border-stone-300">
                        Hiển thị hotline ở chân trang
                    </label>
                </div>
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $settings['email'] ?? '') }}" maxlength="255" class="form-input">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-stone-600">
                        <input type="hidden" name="show_email" value="0">
                        <input type="checkbox" name="show_email" value="1" @checked(old('show_email', $settings['show_email'] ?? '0') == '1') class="rounded border-stone-300">
                        Hiển thị email ở chân trang
                    </label>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <label for="facebook_url" class="form-label">Link Facebook</label>
                    <input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" class="form-input" placeholder="https://facebook.com/...">
                    @error('facebook_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="twitter_url" class="form-label">Link Twitter / X</label>
                    <input id="twitter_url" name="twitter_url" type="url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" class="form-input" placeholder="https://x.com/...">
                    @error('twitter_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="instagram_url" class="form-label">Link Instagram</label>
                    <input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" class="form-input" placeholder="https://instagram.com/...">
                    @error('instagram_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="youtube_url" class="form-label">Link YouTube</label>
                    <input id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" class="form-input" placeholder="https://youtube.com/...">
                    @error('youtube_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tiktok_url" class="form-label">Link TikTok (tùy chọn)</label>
                    <input id="tiktok_url" name="tiktok_url" type="url" value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}" class="form-input" placeholder="https://tiktok.com/@...">
                    @error('tiktok_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-1 text-sm font-bold text-stone-900">Nội dung trang Giới thiệu</h2>
            <p class="mb-3 text-xs text-stone-500">Dùng tiêu đề cấp 2 (H2) để chia mục. Footer liên kết tới các mục có id: ton-chi, hoi-dong-bien-tap, huong-dan-gui-bai, ban-quyen (nếu có).</p>
            <input type="hidden" name="about_content" id="about-input" value="{{ old('about_content', $settings['about_content'] ?? '') }}">
            <div data-quill data-input="#about-input" data-upload="{{ route('admin.posts.upload-image') }}"></div>
            @error('about_content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </section>
    </div>

    <div class="space-y-5">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-1 text-sm font-bold text-stone-900">Ảnh bìa tạp chí (footer)</h2>
            <p class="mb-3 text-xs text-stone-500">Ảnh dọc, tỉ lệ khoảng 3:4.</p>
            <div class="mb-3 flex justify-center rounded-lg bg-wine p-4" x-show="src" x-cloak>
                <img :src="src" alt="Xem trước bìa tạp chí" class="h-48 w-auto rounded-sm shadow-lg">
            </div>
            <input type="file" name="footer_cover" accept="image/jpeg,image/png,image/webp" @change="pick($event)"
                   class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
            @error('footer_cover')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-1 text-sm font-bold text-stone-900">Quảng cáo cột phải (trang bài viết)</h2>
            <p class="mb-3 text-xs text-stone-500">Ảnh dọc hiển thị dưới “Tin nổi bật”.</p>
            @php($adImg = array_key_exists('ad_image', $settings) ? $settings['ad_image'] : 'images/demo/ad-jollibee.jpg')
            @if (filled($adImg))
                <img src="{{ \App\Support\Media::url($adImg) }}" alt="Ảnh quảng cáo hiện tại" class="mb-3 h-40 w-auto rounded">
                <label class="mb-3 inline-flex items-center gap-2 text-xs text-red-700">
                    <input type="checkbox" name="remove_ad_image" value="1" class="rounded border-stone-300">
                    Xóa ảnh quảng cáo hiện tại (khối quảng cáo sẽ ẩn)
                </label>
            @else
                <p class="mb-3 text-xs text-stone-500">Chưa có ảnh quảng cáo — tải ảnh lên để hiển thị.</p>
            @endif
            <input type="file" name="ad_image" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
            @error('ad_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            <label for="ad_url" class="form-label mt-3">Link khi bấm vào quảng cáo</label>
            <input id="ad_url" name="ad_url" type="url" value="{{ old('ad_url', $settings['ad_url'] ?? '') }}" maxlength="255" class="form-input" placeholder="https://...">
            @error('ad_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            <label class="mt-3 inline-flex items-center gap-2 text-xs text-stone-600">
                <input type="hidden" name="show_ad" value="0">
                <input type="checkbox" name="show_ad" value="1" @checked(old('show_ad', $settings['show_ad'] ?? '1') == '1') class="rounded border-stone-300">
                Hiển thị quảng cáo
            </label>
        </section>

        <button type="submit" class="btn btn-primary w-full !py-2.5">Lưu cấu hình</button>
    </div>
</form>

@endsection
