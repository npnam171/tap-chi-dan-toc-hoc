<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['Vũ điệu hoàng hôn Tây Nguyên', 'images/demo/hero-1.jpg', '/bai-viet/nghe-thuat-dien-tau-cong-chieng-trong-doi-song-nguoi-e-de'],
            ['Đêm hội cồng chiêng bên nhà rông', 'images/demo/hero-2.jpg', '/bai-viet/am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan'],
            ['Nhà dài Ê Đê giữa đại ngàn', 'images/demo/hero-3.jpg', '/bai-viet/nha-dai-e-de-dau-an-kien-truc-doc-dao-cua-nguoi-dan-vung-nui'],
            ['Lễ hội giữa sương sớm', 'images/demo/hero-4.jpg', '/bai-viet/le-hoi-truyen-thong-cua-nguoi-e-de-giua-dai-ngan'],
            ['Đoàn rước truyền thống', 'images/demo/hero-5.jpg', '/bai-viet/le-hoi-truyen-thong-cua-nguoi-e-de-giua-dai-ngan'],
        ];

        foreach ($slides as $i => [$title, $image, $link]) {
            HeroSlide::updateOrCreate(
                ['image' => $image],
                ['title' => $title, 'link_url' => $link, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
