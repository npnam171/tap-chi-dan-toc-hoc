<?php

namespace Database\Seeders;

use App\Models\FeatureBanner;
use App\Models\Post;
use Illuminate\Database\Seeder;

class FeatureBannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'main_title' => 'VĂN HÓA',
                'script_title' => 'Người Ê Đê',
                'subtitle' => 'Khám phá những giá trị truyền thống làm nên bản sắc người Ê Đê.',
                'description' => 'Trong không gian văn hóa Tây Nguyên, người Ê Đê lưu giữ một di sản phong phú được hình thành qua nhiều thế hệ. Bản sắc ấy không chỉ hiện diện trong những giá trị vật thể mà còn được thể hiện qua cách con người tổ chức cuộc sống, gắn bó với buôn làng và trao truyền ký ức cộng đồng.',
                'background_image' => 'images/demo/banner-van-hoa.jpg',
                'text_position' => 'left',
                'link_url' => '/bai-viet/van-hoa-nguoi-e-de',
                'sort_order' => 1,
            ],
            [
                'main_title' => 'CỒNG CHIÊNG',
                'script_title' => 'Nghệ thuật',
                'subtitle' => 'Âm vang cồng chiêng – Linh hồn văn hóa đại ngàn.',
                'description' => 'Nghệ thuật cồng chiêng là nét di sản tiêu biểu trong đời sống văn hóa của người Ê Đê, gắn liền với các nghi lễ, lễ hội và sinh hoạt cộng đồng. Âm thanh cồng chiêng không chỉ thể hiện niềm tin tâm linh mà còn góp phần kết nối các thế hệ, lưu giữ bản sắc văn hóa và tinh thần đoàn kết của buôn làng Tây Nguyên.',
                'background_image' => 'images/demo/banner-cong-chieng.jpg',
                'text_position' => 'right',
                'link_url' => '/bai-viet/am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan',
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            FeatureBanner::updateOrCreate(['main_title' => $banner['main_title']], $banner + ['is_active' => true]);
        }
    }
}
