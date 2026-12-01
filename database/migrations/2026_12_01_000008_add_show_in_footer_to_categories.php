<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Tách chuyên mục footer khỏi header: footer chỉ hiện 4 chuyên mục được đánh dấu. */
return new class extends Migration
{
    private const FOOTER = ['Dân tộc học', 'Tôn giáo và tín ngưỡng', 'Văn hóa và cộng đồng', 'Bảo tồn và phát triển'];

    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('show_in_footer')->default(false)->after('show_in_menu');
        });

        $order = (int) DB::table('categories')->max('sort_order');

        foreach (self::FOOTER as $i => $name) {
            $existing = DB::table('categories')->whereRaw('lower(name) = ?', [mb_strtolower($name)])->first();

            if ($existing) {
                DB::table('categories')->where('id', $existing->id)->update(['show_in_footer' => true]);
                continue;
            }

            DB::table('categories')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => null,
                'show_in_menu' => false,
                'show_in_footer' => true,
                'sort_order' => $order + $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('show_in_footer');
        });
    }
};
