<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_banners', function (Blueprint $table) {
            $table->id();
            $table->string('script_title')->nullable();   // chữ viết tay: "Người Ê Đê"
            $table->string('main_title');                 // chữ serif lớn: "VĂN HÓA"
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('background_image');
            $table->enum('text_position', ['left', 'right'])->default('left');
            $table->string('link_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_banners');
    }
};
