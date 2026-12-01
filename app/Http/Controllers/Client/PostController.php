<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PostController extends Controller
{
    public function show(string $slug): View
    {
        $post = Post::query()->with('category')->where('slug', $slug)->firstOrFail();

        if ($post->isPublished()) {
            // Tăng lượt xem bằng query thô để không làm đổi updated_at của bài viết.
            DB::table('posts')->where('id', $post->id)->increment('views');
            $post->views = $post->views + 1;
        } else {
            // Bài nháp / chưa tới giờ đăng: chỉ quản trị viên được xem trước.
            abort_unless(Auth::check() && Auth::user()->isAdmin(), 404);
        }

        $popularPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('views')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        return view('client.post.show', compact('post', 'popularPosts'));
    }
}
