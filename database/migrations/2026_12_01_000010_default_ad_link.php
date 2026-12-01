<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Quảng cáo Jollibee mặc định trỏ tới website của họ; xóa cache cấu hình để hiện ngay. */
return new class extends Migration
{
    public function up(): void
    {
        $row = DB::table('settings')->where('key', 'ad_url')->first();

        if (! $row) {
            DB::table('settings')->insert(['key' => 'ad_url', 'value' => 'https://jollibee.com.vn/']);
        } elseif (blank($row->value)) {
            DB::table('settings')->where('key', 'ad_url')->update(['value' => 'https://jollibee.com.vn/']);
        }

        foreach (['ad_image' => 'images/demo/ad-jollibee.jpg', 'show_ad' => '1'] as $key => $value) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert(['key' => $key, 'value' => $value]);
            }
        }

        cache()->forget(Setting::CACHE_KEY);
    }

    public function down(): void
    {
    }
};
