<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FeatureBanner;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Kiểm tra khu vực /admin: phân quyền, các trang và CRUD. */
class AdminSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::where('email', 'admin@tapchi.vn')->firstOrFail();
    }

    // ---------- Xác thực & phân quyền ----------

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (['/admin', '/admin/posts', '/admin/categories', '/admin/slides', '/admin/feature-banners', '/admin/settings'] as $uri) {
            $this->get($uri)->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_page_renders(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Đăng nhập');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->post('/admin/login', ['email' => 'admin@tapchi.vn', 'password' => 'Admin@123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@tapchi.vn', 'password' => 'sai-mat-khau'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_access_admin(): void
    {
        $user = User::create(['name' => 'Bạn đọc', 'email' => 'user@tapchi.vn', 'password' => 'secret123']);
        $this->assertSame('user', $user->fresh()->role);

        $this->actingAs($user)->get('/admin')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'user@tapchi.vn', 'password' => 'secret123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ---------- Các trang quản trị ----------

    public function test_all_admin_pages_render(): void
    {
        $post = Post::firstOrFail();
        $category = Category::firstOrFail();
        $slide = HeroSlide::firstOrFail();
        $banner = FeatureBanner::firstOrFail();

        $this->actingAs($this->admin());

        $urls = [
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.posts.index', ['q' => 'cồng', 'status' => 'published', 'category_id' => $category->id]),
            route('admin.posts.create'),
            route('admin.posts.edit', $post),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $category),
            route('admin.slides.index'),
            route('admin.slides.create'),
            route('admin.slides.edit', $slide),
            route('admin.feature-banners.index'),
            route('admin.feature-banners.create'),
            route('admin.feature-banners.edit', $banner),
            route('admin.settings.edit'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_dashboard_shows_stats(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tổng bài viết')
            ->assertSee('Top 5 bài đọc nhiều nhất')
            ->assertSee('Vẻ đẹp người phụ nữ Ê Đê trong không gian nhà dài');
    }

    // ---------- CRUD bài viết ----------

    public function test_post_crud_flow(): void
    {
        $this->actingAs($this->admin());
        $category = Category::where('slug', 'tin-tuc')->firstOrFail();

        $this->post(route('admin.posts.store'), [
            'category_id' => $category->id,
            'title' => 'Bài thử nghiệm',
            'slug' => '',
            'excerpt' => 'Mô tả ngắn',
            'content' => '<p>Xin chào <strong>Tây Nguyên</strong></p>',
            'hero_script_title' => 'Thử',
            'hero_main_title' => 'NGHIỆM',
            'author_name' => 'Tác giả A',
            'layout' => 'plain',
            'status' => 'published',
            'is_featured_home' => '1',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 800, 600),
            'banner_image' => UploadedFile::fake()->image('banner.jpg', 1600, 700),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Bài thử nghiệm')->firstOrFail();
        $this->assertSame('bai-thu-nghiem', $post->slug);
        $this->assertTrue($post->is_featured_home);
        $this->assertFalse($post->is_sidebar_highlight);
        $this->assertNotNull($post->published_at);
        Storage::disk('public')->assertExists($post->thumbnail);
        Storage::disk('public')->assertExists($post->banner_image);

        // Slug trùng -> tự thêm hậu tố
        $this->post(route('admin.posts.store'), [
            'category_id' => $category->id,
            'title' => 'Bài thử nghiệm',
            'status' => 'draft',
        ])->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['slug' => 'bai-thu-nghiem-2', 'status' => 'draft']);

        // Cập nhật
        $this->put(route('admin.posts.update', $post), [
            'category_id' => $category->id,
            'title' => 'Bài thử nghiệm đã sửa',
            'slug' => 'bai-sua',
            'status' => 'draft',
            'is_sidebar_highlight' => '1',
            'remove_thumbnail' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('bai-sua', $post->slug);
        $this->assertSame('draft', $post->status);
        $this->assertTrue($post->is_sidebar_highlight);
        $this->assertFalse($post->is_featured_home);
        $this->assertNull($post->thumbnail);

        // Bật/tắt nhanh
        $this->patch(route('admin.posts.toggle', [$post, 'is_featured_home']))->assertRedirect();
        $this->assertTrue($post->fresh()->is_featured_home);
        $this->patch(route('admin.posts.toggle', [$post, 'status']))->assertRedirect();
        $this->assertSame('published', $post->fresh()->status);
        $this->patch(route('admin.posts.toggle', [$post, 'views']))->assertNotFound();

        // Xóa
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_post_validation_errors(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), ['title' => ''])
            ->assertRedirect(route('admin.posts.create'))
            ->assertSessionHasErrors(['title', 'category_id', 'status']);
    }

    public function test_editor_image_upload(): void
    {
        $response = $this->actingAs($this->admin())
            ->postJson(route('admin.posts.upload-image'), [
                'image' => UploadedFile::fake()->image('inline.png', 600, 400),
            ])
            ->assertOk()
            ->assertJsonStructure(['url']);

        $url = $response->json('url');
        $this->assertStringStartsWith('/storage/uploads/', $url);
        Storage::disk('public')->assertExists(substr($url, strlen('/storage/')));
    }

    // ---------- CRUD chuyên mục ----------

    public function test_category_crud_flow(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.categories.store'), [
            'name' => 'Khảo cổ học',
            'slug' => '',
            'description' => 'Mô tả',
            'show_in_menu' => '1',
            'sort_order' => '9',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'khao-co-hoc')->firstOrFail();
        $this->assertTrue($category->show_in_menu);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Khảo cổ học (sửa)',
            'slug' => 'khao-co-hoc',
            'show_in_menu' => '0',
            'sort_order' => '10',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertFalse($category->fresh()->show_in_menu);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_posts_cannot_be_deleted(): void
    {
        $category = Category::where('slug', 'van-hoa')->firstOrFail();

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    // ---------- CRUD Hero slide ----------

    public function test_slide_crud_flow(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.slides.store'), [
            'title' => 'Slide thử',
            'image' => UploadedFile::fake()->image('slide.jpg', 1600, 400),
            'sort_order' => '20',
            'is_active' => '1',
            'focus_y' => '30',
        ])->assertRedirect(route('admin.slides.index'));

        $slide = HeroSlide::where('title', 'Slide thử')->firstOrFail();
        $this->assertSame(30, $slide->focus_y);
        $this->get(route('admin.slides.edit', $slide))->assertSee('name="focus_y"', false);
        Storage::disk('public')->assertExists($slide->image);

        $this->patch(route('admin.slides.toggle', $slide))->assertRedirect();
        $this->assertFalse($slide->fresh()->is_active);

        $this->put(route('admin.slides.update', $slide), ['title' => 'Slide đã sửa', 'sort_order' => '3', 'focus_y' => '55'])
            ->assertRedirect(route('admin.slides.index'));
        $this->assertSame('Slide đã sửa', $slide->fresh()->title);
        $this->assertSame(55, $slide->fresh()->focus_y);

        $this->delete(route('admin.slides.destroy', $slide))->assertRedirect(route('admin.slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_slide_requires_image_on_create(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.slides.store'), ['title' => 'Không ảnh'])
            ->assertSessionHasErrors('image');
    }

    // ---------- CRUD Feature banner ----------

    public function test_feature_banner_crud_flow(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.feature-banners.store'), [
            'main_title' => 'LỄ HỘI',
            'script_title' => 'Mùa xuân',
            'text_position' => 'right',
            'background_image' => UploadedFile::fake()->image('bg.jpg', 1600, 700),
            'sort_order' => '5',
            'is_active' => '1',
        ])->assertRedirect(route('admin.feature-banners.index'));

        $banner = FeatureBanner::where('main_title', 'LỄ HỘI')->firstOrFail();
        $this->assertSame('right', $banner->text_position);
        Storage::disk('public')->assertExists($banner->background_image);

        $this->patch(route('admin.feature-banners.toggle', $banner))->assertRedirect();
        $this->assertFalse($banner->fresh()->is_active);

        $this->put(route('admin.feature-banners.update', $banner), [
            'main_title' => 'LỄ HỘI MỚI',
            'text_position' => 'left',
        ])->assertRedirect(route('admin.feature-banners.index'));
        $this->assertSame('LỄ HỘI MỚI', $banner->fresh()->main_title);

        $this->delete(route('admin.feature-banners.destroy', $banner))
            ->assertRedirect(route('admin.feature-banners.index'));
        $this->assertDatabaseMissing('feature_banners', ['id' => $banner->id]);
    }

    // ---------- Cấu hình ----------

    public function test_settings_can_be_updated(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.settings.update'), [
                'site_name' => 'TẠP CHÍ THỬ & NGHIỆM',
                'address' => '1 Phố Thử, Hà Nội',
                'hotline' => '0900 000 000',
                'show_address' => '1',
                'email' => 'test@tapchi.vn',
                'facebook_url' => 'https://facebook.com/tapchi',
                'twitter_url' => 'https://x.com/tapchi',
                'instagram_url' => 'https://instagram.com/tapchi',
                'youtube_url' => 'https://youtube.com/@tapchi',
                'about_content' => '<p>Giới thiệu mới</p>',
                'footer_cover' => UploadedFile::fake()->image('cover.jpg', 600, 800),
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('TẠP CHÍ THỬ & NGHIỆM', Setting::get('site_name'));
        $this->assertSame('0900 000 000', Setting::get('hotline'));
        Storage::disk('public')->assertExists(Setting::get('footer_cover'));

        $this->get('/')->assertSee('TẠP CHÍ THỬ')->assertSee('1 Phố Thử, Hà Nội')
            ->assertSeeInOrder(['aria-label="Facebook"', 'aria-label="Twitter / X"', 'aria-label="Instagram"', 'aria-label="YouTube"'], false);
        $this->get('/gioi-thieu')->assertSee('Giới thiệu mới');
    }
}
