<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $about = <<<'HTML'
<p><strong>Tạp chí Dân tộc học &amp; Tôn giáo học</strong> là ấn phẩm khoa học – văn hóa chuyên về nghiên cứu, giới thiệu và lan tỏa các giá trị văn hóa, tín ngưỡng, tôn giáo của các dân tộc Việt Nam.</p>
<h2 id="ton-chi">Tôn chỉ và mục đích</h2>
<p>Tạp chí hướng tới việc ghi chép, lưu giữ và giới thiệu những di sản văn hóa vật thể và phi vật thể của cộng đồng các dân tộc; góp phần bảo tồn bản sắc, thúc đẩy đối thoại văn hóa và nâng cao hiểu biết về đời sống tín ngưỡng, tôn giáo trong xã hội đương đại.</p>
<h2 id="hoi-dong-bien-tap">Hội đồng biên tập</h2>
<p>Hội đồng biên tập gồm các nhà khoa học, nhà nghiên cứu và cán bộ quản lý văn hóa có nhiều năm kinh nghiệm trong lĩnh vực dân tộc học, tôn giáo học và nhân học văn hóa.</p>
<h2 id="huong-dan-gui-bai">Hướng dẫn gửi bài</h2>
<p>Bài viết gửi đến Tạp chí cần có nội dung trung thực, trích dẫn nguồn rõ ràng, chưa đăng ở ấn phẩm khác. Ban biên tập có quyền biên tập, chỉnh sửa hình thức để phù hợp với quy định xuất bản.</p>
<h2 id="thong-tin-xuat-ban">Thông tin xuất bản</h2>
<p>Tạp chí Dân tộc học &amp; Tôn giáo học do Tòa soạn biên tập và xuất bản; thông tin giấy phép, tổng biên tập và địa chỉ tòa soạn được cập nhật tại chân trang.</p>
<h2 id="quy-dinh-bien-tap">Quy định biên tập</h2>
<p>Bài viết được Ban biên tập đọc duyệt, kiểm tra nguồn trích dẫn và hình ảnh trước khi đăng. Tác giả chịu trách nhiệm về nội dung và quyền sử dụng tư liệu trong bài.</p>
<h2 id="ban-quyen">Chính sách bản quyền</h2>
<p>Mọi nội dung đăng tải trên Tạp chí thuộc quyền sở hữu của Tòa soạn. Việc sao chép, trích dẫn cần ghi rõ nguồn &quot;Tạp chí Dân tộc học &amp; Tôn giáo học&quot;.</p>
HTML;

        $values = [
            'site_name' => 'DÂN TỘC HỌC & TÔN GIÁO HỌC',
            'footer_cover' => 'images/demo/cover.jpg',
            'ad_image' => 'images/demo/ad-jollibee.jpg',
            'ad_url' => 'https://jollibee.com.vn/',
            'show_ad' => '1',
            'show_address' => '1',
            'address' => 'Tầng 9, Tòa A, số 1 Liễu Giai, phường Ngọc Hà, Hà Nội',
            'hotline' => '024 3333 0000',
            'email' => 'toasoan@tapchi.vn',
            'facebook_url' => 'https://facebook.com/',
            'twitter_url' => 'https://x.com/',
            'instagram_url' => 'https://instagram.com/',
            'youtube_url' => 'https://youtube.com/',
            'tiktok_url' => '',
            'about_content' => $about,
        ];

        foreach ($values as $key => $value) {
            Setting::put($key, $value);
        }
    }
}
