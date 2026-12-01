<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['Vũ điệu hoàng hôn Tây Nguyên', 'images/demo/hero-1.jpg'],
            ['Đêm hội cồng chiêng bên nhà rông', 'images/demo/hero-2.jpg'],
            ['Nhà dài Ê Đê giữa đại ngàn', 'images/demo/hero-3.jpg'],
            ['Lễ hội giữa sương sớm', 'images/demo/hero-4.jpg'],
            ['Đoàn rước truyền thống', 'images/demo/hero-5.jpg'],
        ];

        foreach ($slides as $i => [$title, $image]) {
            HeroSlide::updateOrCreate(
                ['image' => $image],
                ['title' => $title, 'link_url' => null, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
