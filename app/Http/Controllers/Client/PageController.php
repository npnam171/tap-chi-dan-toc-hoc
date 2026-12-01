<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('client.pages.about', [
            'content' => Setting::get('about_content', '<p>Nội dung giới thiệu đang được cập nhật.</p>'),
        ]);
    }
}
