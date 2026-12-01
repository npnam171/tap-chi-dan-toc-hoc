<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Tiêu đề mục (dạng slug) => id neo mà footer liên kết tới. */
    private const ANCHORS = [
        'ton-chi-va-muc-dich' => 'ton-chi',
        'ton-chi-muc-dich' => 'ton-chi',
        'hoi-dong-bien-tap' => 'hoi-dong-bien-tap',
        'huong-dan-gui-bai' => 'huong-dan-gui-bai',
        'chinh-sach-ban-quyen' => 'ban-quyen',
        'thong-tin-xuat-ban' => 'thong-tin-xuat-ban',
        'quy-dinh-bien-tap' => 'quy-dinh-bien-tap',
    ];

    public function about(): View
    {
        $content = Setting::get('about_content', '<p>Nội dung giới thiệu đang được cập nhật.</p>');

        return view('client.pages.about', ['content' => $this->withAnchors($content)]);
    }

    /** Trình soạn thảo có thể xóa thuộc tính id: tự gắn lại id cho các thẻ H2 theo tiêu đề. */
    private function withAnchors(string $html): string
    {
        return preg_replace_callback('/<h2(\s[^>]*)?>(.*?)<\/h2>/su', function ($m) {
            $slug = Str::slug(strip_tags($m[2]));
            $id = self::ANCHORS[$slug] ?? $slug;
            $attrs = preg_replace('/\sid="[^"]*"/u', '', $m[1] ?? '');

            return '<h2'.$attrs.' id="'.$id.'" class="scroll-mt-24">'.$m[2].'</h2>';
        }, $html) ?? $html;
    }
}
