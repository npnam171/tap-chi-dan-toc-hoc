<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Cập nhật dữ liệu cho bản chỉnh theo thiết kế (an toàn khi chạy trên DB đã seed):
 *  - Thêm link Twitter/X, Instagram mặc định nếu chưa có; xóa link TikTok mẫu đã seed trước đó.
 *  - Bài "Âm vang cồng chiêng" dùng ảnh hero riêng (article-hero.jpg) cho khớp thiết kế.
 */
return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'twitter_url' => 'https://x.com/',
            'instagram_url' => 'https://instagram.com/',
        ];

        foreach ($defaults as $key => $value) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert(['key' => $key, 'value' => $value]);
            }
        }

        DB::table('settings')->where('key', 'tiktok_url')->where('value', 'https://tiktok.com/')->update(['value' => '']);

        DB::table('posts')
            ->where('slug', 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan')
            ->where('banner_image', 'images/demo/banner-cong-chieng.jpg')
            ->update(['banner_image' => 'images/demo/article-hero.jpg']);

        Cache::forget(Setting::CACHE_KEY);
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['twitter_url', 'instagram_url'])->delete();
        Cache::forget(Setting::CACHE_KEY);
    }
};
