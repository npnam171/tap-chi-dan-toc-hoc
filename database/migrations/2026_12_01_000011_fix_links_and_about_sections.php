<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Đồng bộ link/tiêu đề với bản thiết kế mới (.ai) và bổ sung mục Giới thiệu cho footer. */
return new class extends Migration
{
    public function up(): void
    {
        // Bài viết: tiêu đề + slug theo thiết kế
        $renames = [
            'khong-gian-sinh-hoat-ben-trong-cua-nha-dai-cua-nguoi-e-de' => [
                'khong-gian-sinh-hoat-ben-trong-cua-nha-dai-dan-toc-e-de',
                'Không gian sinh hoạt bên trong của nhà dài dân tộc Ê Đê',
            ],
            'tai-sao-cong-chieng-duoc-xem-la-linh-hon-cua-buon-lang' => [
                'tai-sao-cong-chieng-tay-nguyen-duoc-cong-nhan-la-di-san-van-hoa-the-gioi',
                'Tại sao cồng chiêng Tây Nguyên được công nhận là di sản văn hóa thế giới?',
            ],
        ];
        foreach ($renames as $old => [$new, $title]) {
            DB::table('posts')->where('slug', $old)->update(['slug' => $new, 'title' => $title]);
        }

        DB::table('posts')->where('slug', 'nghe-thuat-dien-tau-cong-chieng-trong-doi-song-nguoi-e-de')
            ->update(['title' => 'Nghệ thuật diễn tấu cồng chiêng trong đời sống Ê Đê']);

        // Banner "Văn hóa Người Ê Đê" -> bài viết cùng tên
        DB::table('feature_banners')->where('link_url', '/chuyen-muc/van-hoa')->update(['link_url' => '/bai-viet/van-hoa-nguoi-e-de']);

        // Slide hero chưa có link -> bài viết liên quan
        $heroLinks = [
            'images/demo/hero-1.jpg' => '/bai-viet/nghe-thuat-dien-tau-cong-chieng-trong-doi-song-nguoi-e-de',
            'images/demo/hero-2.jpg' => '/bai-viet/am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan',
            'images/demo/hero-3.jpg' => '/bai-viet/nha-dai-e-de-dau-an-kien-truc-doc-dao-cua-nguoi-dan-vung-nui',
            'images/demo/hero-4.jpg' => '/bai-viet/le-hoi-truyen-thong-cua-nguoi-e-de-giua-dai-ngan',
            'images/demo/hero-5.jpg' => '/bai-viet/le-hoi-truyen-thong-cua-nguoi-e-de-giua-dai-ngan',
        ];
        foreach ($heroLinks as $image => $link) {
            DB::table('hero_slides')->where('image', $image)->where(fn ($q) => $q->whereNull('link_url')->orWhere('link_url', ''))->update(['link_url' => $link]);
        }

        // Trang Giới thiệu: bổ sung các mục mà footer liên kết tới nếu còn thiếu
        $about = (string) DB::table('settings')->where('key', 'about_content')->value('value');
        $sections = [
            'Hội đồng biên tập' => '<p>Hội đồng biên tập gồm các nhà khoa học, nhà nghiên cứu và cán bộ quản lý văn hóa có nhiều năm kinh nghiệm trong lĩnh vực dân tộc học, tôn giáo học và nhân học văn hóa.</p>',
            'Hướng dẫn gửi bài' => '<p>Bài viết gửi đến Tạp chí cần có nội dung trung thực, trích dẫn nguồn rõ ràng, chưa đăng ở ấn phẩm khác. Ban biên tập có quyền biên tập, chỉnh sửa hình thức để phù hợp với quy định xuất bản.</p>',
            'Thông tin xuất bản' => '<p>Tạp chí Dân tộc học &amp; Tôn giáo học do Tòa soạn biên tập và xuất bản; thông tin giấy phép, tổng biên tập và địa chỉ tòa soạn được cập nhật tại chân trang.</p>',
            'Quy định biên tập' => '<p>Bài viết được Ban biên tập đọc duyệt, kiểm tra nguồn trích dẫn và hình ảnh trước khi đăng. Tác giả chịu trách nhiệm về nội dung và quyền sử dụng tư liệu trong bài.</p>',
            'Chính sách bản quyền' => '<p>Mọi nội dung đăng tải trên Tạp chí thuộc quyền sở hữu của Tòa soạn. Việc sao chép, trích dẫn cần ghi rõ nguồn &quot;Tạp chí Dân tộc học &amp; Tôn giáo học&quot;.</p>',
        ];
        $changed = false;
        foreach ($sections as $heading => $body) {
            if (mb_stripos(strip_tags($about), $heading) === false) {
                $about .= "\n<h2>{$heading}</h2>\n{$body}";
                $changed = true;
            }
        }
        if ($changed) {
            $exists = DB::table('settings')->where('key', 'about_content')->exists();
            $exists
                ? DB::table('settings')->where('key', 'about_content')->update(['value' => $about])
                : DB::table('settings')->insert(['key' => 'about_content', 'value' => $about]);
        }

        cache()->forget(Setting::CACHE_KEY);
    }

    public function down(): void
    {
    }
};
