<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Múi giờ Việt Nam cho toàn bộ ứng dụng (ngày đăng, "now()" ...)
        date_default_timezone_set('Asia/Ho_Chi_Minh');
    }

    public function boot(): void
    {
        // Dữ liệu dùng chung cho layout Client (header + footer).
        View::composer('client.layouts.app', function ($view) {
            $view->with([
                'settings' => Setting::allCached(),
                'menuCategories' => Category::query()
                    ->where('show_in_menu', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
                'footerCategories' => Category::query()
                    ->where('show_in_footer', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ]);
        });

        // Cột "Tin nổi bật" dùng chung cho trang chủ và trang chi tiết.
        View::composer('client.partials.sidebar-featured', function ($view) {
            $view->with('sidebarPosts', Post::query()
                ->published()
                ->where('is_sidebar_highlight', true)
                ->orderByDesc('published_at')
                ->orderBy('id')
                ->limit(4)
                ->get());
        });
    }
}
