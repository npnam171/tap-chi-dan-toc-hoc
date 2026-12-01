<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class ExportSearchIndex extends Command
{
    protected $signature = 'site:search-index {--path=scripts/search-index.json}';

    protected $description = 'Xuất chỉ mục bài viết (JSON) cho tìm kiếm của bản website tĩnh';

    public function handle(): int
    {
        $items = Post::query()->with('category')->published()->orderByDesc('published_at')->get()
            ->map(fn (Post $p) => [
                'title' => $p->title,
                'excerpt' => $p->excerpt,
                'text' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $p->content)))),
                'url' => $p->url,
                'thumb' => $p->thumbnail_url,
                'category' => $p->category?->name,
                'category_url' => $p->category?->url,
                'date' => $p->published_label,
            ])->values();

        file_put_contents(base_path($this->option('path')), json_encode($items, JSON_UNESCAPED_UNICODE));
        $this->info('Đã xuất '.$items->count().' bài.');

        return self::SUCCESS;
    }
}
