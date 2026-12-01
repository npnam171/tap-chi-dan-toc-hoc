<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\FeatureBanner;
use App\Models\HeroSlide;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Số bài hiển thị trong carousel "ĐỌC NHIỀU". */
    private const POPULAR_LIMIT = 8;

    public function index(): View
    {
        // Slug các bài đang hiển thị: link tới bài đã tắt/ẩn sẽ bị bỏ để tránh trang 404
        $liveSlugs = Post::query()->published()->pluck('slug')->all();

        $slides = HeroSlide::query()->active()->ordered()->get()
            ->each(fn (HeroSlide $slide) => $slide->link_url = $this->liveLink($slide->link_url, $liveSlugs));

        // 2 khối ảnh lớn đầu trang chủ
        $featuredPosts = Post::query()
            ->with('category')
            ->published()
            ->where('is_featured_home', true)
            ->orderByDesc('published_at')
            ->orderBy('id')
            ->limit(2)
            ->get();

        $banners = FeatureBanner::query()->active()->ordered()->get()
            ->each(fn (FeatureBanner $banner) => $banner->link_url = $this->liveLink($banner->link_url, $liveSlugs));

        $popularPosts = Post::query()
            ->published()
            ->orderByDesc('views')
            ->orderByDesc('published_at')
            ->limit(self::POPULAR_LIMIT)
            ->get();

        return view('client.home', compact('slides', 'featuredPosts', 'banners', 'popularPosts'));
    }

    /** Trả về null nếu link trỏ tới /bai-viet/{slug} của bài không còn hiển thị. */
    private function liveLink(?string $url, array $liveSlugs): ?string
    {
        if ($url && preg_match('#/bai-viet/([^/?\#]+)#', $url, $m) && ! in_array(urldecode($m[1]), $liveSlugs, true)) {
            return null;
        }

        return $url;
    }
}
