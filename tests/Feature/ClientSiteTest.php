<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Kiểm tra toàn bộ trang Client trả về 200 (không lỗi 500) với dữ liệu seed. */
class ClientSiteTest extends TestCase
{
    use RefreshDatabase;

    private const MAIN_SLUG = 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_renders_all_blocks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tin nổi bật')
            ->assertSee('Đọc nhiều')
            ->assertSee('Lễ hội truyền thống của người Ê Đê giữa đại ngàn')
            ->assertSee('Nghệ thuật diễn tấu cồng chiêng trong đời sống Ê Đê')
            ->assertSee('VĂN HÓA')
            ->assertSee('Người Ê Đê')
            ->assertSee('Nghệ thuật')
            ->assertSee('CỒNG CHIÊNG')
            ->assertSee('Tác giả: Ngọc Dũng');
    }

    public function test_home_has_four_sidebar_posts_and_two_featured_posts(): void
    {
        $this->assertSame(4, Post::where('is_sidebar_highlight', true)->count());
        $this->assertSame(2, Post::where('is_featured_home', true)->count());
        $this->assertSame(14, Post::count());
    }

    public function test_post_detail_renders_and_increments_views(): void
    {
        $post = Post::where('slug', self::MAIN_SLUG)->firstOrFail();
        $before = $post->views;

        $this->get('/bai-viet/'.self::MAIN_SLUG)
            ->assertOk()
            ->assertSee('Âm vang cồng chiêng - Linh hồn văn hóa đại ngàn')
            ->assertSee('Minh Hồng')
            ->assertSee('Minh Phan')
            ->assertSee('21/10/2026')
            ->assertSee('Copy link')
            ->assertSee('Tin nổi bật');

        $this->assertSame($before + 1, $post->fresh()->views);
    }

    public function test_unknown_post_and_category_return_404(): void
    {
        $this->get('/bai-viet/khong-ton-tai')->assertNotFound();
        $this->get('/chuyen-muc/khong-ton-tai')->assertNotFound();
    }

    public function test_draft_post_is_hidden_from_guests_but_previewable_by_admin(): void
    {
        $post = Post::where('slug', self::MAIN_SLUG)->firstOrFail();
        $post->update(['status' => 'draft']);
        $views = $post->views;

        $this->get('/bai-viet/'.self::MAIN_SLUG)->assertNotFound();

        $admin = User::where('email', 'admin@tapchi.vn')->firstOrFail();
        $this->actingAs($admin)->get('/bai-viet/'.self::MAIN_SLUG)->assertOk();

        // Xem trước bài nháp không tăng lượt xem
        $this->assertSame($views, $post->fresh()->views);
    }

    public function test_every_category_page_renders(): void
    {
        foreach (Category::all() as $category) {
            $this->get('/chuyen-muc/'.$category->slug)->assertOk()->assertSee($category->name);
        }
    }

    public function test_category_page_is_paginated(): void
    {
        $category = Category::where('slug', 'van-hoa')->firstOrFail();
        $author = User::first();

        for ($i = 1; $i <= 12; $i++) {
            Post::create([
                'category_id' => $category->id,
                'user_id' => $author->id,
                'title' => 'Bài phân trang '.$i,
                'slug' => 'bai-phan-trang-'.$i,
                'status' => 'published',
                'published_at' => now()->subMinutes($i),
            ]);
        }

        $this->get('/chuyen-muc/van-hoa')->assertOk();
        $this->get('/chuyen-muc/van-hoa?page=2')->assertOk();
    }

    public function test_about_page_renders(): void
    {
        $this->get('/gioi-thieu')->assertOk()->assertSee('Tôn chỉ và mục đích');
    }

    public function test_search_page(): void
    {
        $this->get('/tim-kiem')->assertOk();
        $this->get('/tim-kiem?q=Linh hồn văn hóa đại ngàn')->assertOk()->assertSee('Âm vang cồng chiêng');
        $this->get('/tim-kiem?q=zzzzkhongco')->assertOk()->assertSee('Không tìm thấy');
    }

    public function test_menu_and_footer_are_rendered(): void
    {
        $this->get('/')
            ->assertSee('Giới thiệu')
            ->assertSee('Tin tức')
            ->assertSee('Chương trình')
            ->assertSee('Theo dõi chúng tôi')
            ->assertSee('Bảo tồn và phát triển')   // chuyên mục footer
            ->assertSee('Địa chỉ tòa soạn: Tầng 9, Tòa A, số 1 Liễu Giai') // theo thiết kế
            ->assertDontSee('Hotline:');

        \App\Models\Setting::put('show_address', '0');
        $this->get('/')->assertDontSee('Địa chỉ tòa soạn');
    }

    public function test_not_found_page_is_custom(): void
    {
        $this->get('/trang-khong-co')->assertNotFound()->assertSee('Về trang chủ');
    }

    public function test_footer_anchors_exist_on_about_page_and_links_resolve(): void
    {
        $html = $this->get('/gioi-thieu')->assertOk()->getContent();
        foreach (['ton-chi', 'hoi-dong-bien-tap', 'huong-dan-gui-bai', 'thong-tin-xuat-ban', 'quy-dinh-bien-tap', 'ban-quyen'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }

        // Mọi link nội bộ ở trang chủ phải mở được.
        $home = $this->get('/')->assertOk()->getContent();
        preg_match_all('#href="(?:https?://localhost)?(/[^"\#]*)"#', $home, $m);
        foreach (array_unique($m[1]) as $path) {
            if (str_starts_with($path, '/build') || str_starts_with($path, '/images')) {
                continue;
            }
            $this->get($path)->assertOk();
        }
    }

    public function test_home_drops_links_to_unpublished_posts(): void
    {
        $post = \App\Models\Post::query()->where('slug', 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan')->firstOrFail();
        $this->get('/')->assertSee('/bai-viet/'.$post->slug, false);

        $post->update(['status' => \App\Models\Post::STATUS_DRAFT]);
        \Illuminate\Support\Facades\Cache::flush();

        $this->get('/')->assertOk()->assertDontSee('/bai-viet/'.$post->slug, false);
    }

    public function test_home_slide_uses_focus_position(): void
    {
        \App\Models\HeroSlide::query()->update(['is_active' => false]);
        \App\Models\HeroSlide::create(['title' => 'Có mặt người', 'image' => 'images/demo/hero-1.jpg', 'sort_order' => 1, 'is_active' => true, 'focus_y' => 33]);
        \Illuminate\Support\Facades\Cache::flush();

        $this->get('/')->assertOk()->assertSee('object-position: 50% 33%', false);
    }
}
