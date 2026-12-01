<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $keyword = mb_substr($keyword, 0, 100);

        $posts = Post::query()->whereRaw('1 = 0')->paginate(9);

        if ($keyword !== '') {
            // Escape ký tự đặc biệt của LIKE
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $keyword).'%';

            $posts = Post::query()
                ->with('category')
                ->published()
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like);
                })
                ->orderByDesc('published_at')
                ->paginate(9)
                ->withQueryString();
        }

        return view('client.search', compact('keyword', 'posts'));
    }
}
