<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('hero_script_title')->nullable();   // VD: "Nghệ thuật"
            $table->string('hero_main_title')->nullable();     // VD: "CỒNG CHIÊNG"
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('author_name')->nullable();         // Bút danh cuối bài
            $table->unsignedBigInteger('views')->default(0);
            $table->boolean('is_featured_home')->default(false);
            $table->boolean('is_sidebar_highlight')->default(false);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index('views');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
