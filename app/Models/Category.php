<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'show_in_menu',
        'show_in_footer',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'show_in_menu' => 'boolean',
            'show_in_footer' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** Link hiển thị trên menu/footer: danh mục "gioi-thieu" trỏ tới trang Giới thiệu. */
    public function getUrlAttribute(): string
    {
        return $this->slug === 'gioi-thieu'
            ? route('about')
            : route('category.show', $this->slug);
    }
}
