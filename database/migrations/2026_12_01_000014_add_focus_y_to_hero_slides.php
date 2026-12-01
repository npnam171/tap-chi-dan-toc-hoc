<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Vị trí cắt ảnh theo chiều dọc (0 = giữ phần trên, 100 = giữ phần dưới) để không mất khuôn mặt khi ảnh bị cắt. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->unsignedTinyInteger('focus_y')->default(72)->after('link_url');
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn('focus_y');
        });
    }
};
