<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Bố cục bài viết (plain / hero / banner), người thiết kế và khối quảng cáo cột phải. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('layout', 20)->default('plain')->after('slug');
            $table->string('designer_name')->nullable()->after('author_name');
        });

        DB::table('posts')
            ->where('slug', 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan')
            ->update(['layout' => 'hero', 'designer_name' => 'Minh Phan']);

        $defaults = [
            'ad_image' => 'images/demo/ad-jollibee.jpg',
            'ad_url' => 'https://jollibee.com.vn/',
            'show_ad' => '1',
        ];
        foreach ($defaults as $key => $value) {
            if (! DB::table('settings')->where('key', $key)->exists()) {
                DB::table('settings')->insert(['key' => $key, 'value' => $value]);
            }
        }
        cache()->forget(Setting::CACHE_KEY);
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['layout', 'designer_name']);
        });
        DB::table('settings')->whereIn('key', ['ad_image', 'ad_url', 'show_ad'])->delete();
        cache()->forget(Setting::CACHE_KEY);
    }
};
