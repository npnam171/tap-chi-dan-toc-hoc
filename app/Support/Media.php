<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Chuyển đường dẫn ảnh lưu trong DB thành URL hiển thị.
 *  - "images/..."        -> ảnh nằm trong public/ (ảnh demo)
 *  - "http(s)://..." hoặc "/..." -> giữ nguyên
 *  - còn lại             -> file trên disk "public" (storage/app/public) qua public/storage
 */
class Media
{
    public const PLACEHOLDER = 'images/demo/placeholder.jpg';

    public static function url(?string $path, ?string $fallback = self::PLACEHOLDER): ?string
    {
        if (blank($path)) {
            return $fallback ? asset($fallback) : null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    /** Xóa file đã upload (bỏ qua ảnh demo trong public/images và URL ngoài). */
    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', '/', 'images/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
