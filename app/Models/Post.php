<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'layout',
        'designer_name',
        'source_name',
        'hero_script_title',
        'hero_main_title',
        'excerpt',
        'content',
        'thumbnail',
        'banner_image',
        'author_name',
        'views',
        'is_featured_home',
        'is_sidebar_highlight',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'views' => 'integer',
            'is_featured_home' => 'boolean',
            'is_sidebar_highlight' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Bài đã xuất bản và đã tới thời điểm đăng. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && (! $this->published_at || $this->published_at->lte(now()));
    }

    public function getUrlAttribute(): string
    {
        return route('post.show', $this->slug);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return Media::url($this->thumbnail);
    }

    public function getBannerUrlAttribute(): string
    {
        return Media::url($this->banner_image, null) ?? Media::url($this->thumbnail);
    }

    /** Ví dụ: 8:00 21/10/2026 */
    public function getPublishedLabelAttribute(): string
    {
        return ($this->published_at ?? $this->created_at)?->format('G:i d/m/Y') ?? '';
    }
}
