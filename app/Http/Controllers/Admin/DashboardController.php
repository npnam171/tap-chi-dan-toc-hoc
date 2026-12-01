<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Post::count(),
            'published' => Post::where('status', Post::STATUS_PUBLISHED)->count(),
            'draft' => Post::where('status', Post::STATUS_DRAFT)->count(),
            'views' => (int) Post::sum('views'),
        ];

        $topPosts = Post::with('category')->orderByDesc('views')->limit(5)->get();
        $latestPosts = Post::with('category')->orderByDesc('updated_at')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'topPosts', 'latestPosts'));
    }
}
