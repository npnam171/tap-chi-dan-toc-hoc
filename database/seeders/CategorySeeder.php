<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Giới thiệu', 'gioi-thieu', 'Giới thiệu về Tạp chí Dân tộc học & Tôn giáo học.', true, 1],
            ['Tin tức', 'tin-tuc', 'Tin tức, sự kiện về đời sống văn hóa các dân tộc.', true, 2],
            ['Chương trình', 'chuong-trinh', 'Các chương trình, hoạt động của Tạp chí.', true, 3],
            ['Văn hóa', 'van-hoa', 'Bản sắc văn hóa các dân tộc Việt Nam.', false, 4],
            ['Nghệ thuật', 'nghe-thuat', 'Nghệ thuật truyền thống và đời sống tinh thần.', false, 5],
        ];

        // Chuyên mục chỉ hiện ở footer (không lên menu header)
        $footer = [
            ['Dân tộc học', 'dan-toc-hoc', 6],
            ['Tôn giáo và tín ngưỡng', 'ton-giao-va-tin-nguong', 7],
            ['Văn hóa và cộng đồng', 'van-hoa-va-cong-dong', 8],
            ['Bảo tồn và phát triển', 'bao-ton-va-phat-trien', 9],
        ];
        foreach ($footer as [$name, $slug, $order]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'show_in_menu' => false, 'show_in_footer' => true, 'sort_order' => $order,
            ]);
        }

        foreach ($categories as [$name, $slug, $description, $inMenu, $order]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'show_in_menu' => $inMenu,
                    'sort_order' => $order,
                ]
            );
        }
    }
}
