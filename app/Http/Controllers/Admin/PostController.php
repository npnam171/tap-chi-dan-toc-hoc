<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $like = '%'.trim((string) $request->query('q')).'%';
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)->orWhere('author_name', 'like', $like);
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->query('category_id')))
            ->when(in_array($request->query('status'), [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true),
                fn ($q) => $q->where('status', $request->query('status')))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post([
                'status' => Post::STATUS_DRAFT,
                'is_featured_home' => false,
                'is_sidebar_highlight' => false,
            ]),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('uploads/posts', 'public');
        }
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('uploads/posts', 'public');
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã thêm bài viết mới.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $post->id);

        foreach (['thumbnail', 'banner_image'] as $field) {
            if ($request->hasFile($field)) {
                Media::delete($post->{$field});
                $data[$field] = $request->file($field)->store('uploads/posts', 'public');
            } elseif ($request->boolean('remove_'.$field)) {
                Media::delete($post->{$field});
                $data[$field] = null;
            }
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Media::delete($post->thumbnail);
        Media::delete($post->banner_image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Đã xóa bài viết.');
    }

    /** Bật/tắt nhanh: is_featured_home, is_sidebar_highlight, status. */
    public function toggle(Post $post, string $field): RedirectResponse
    {
        abort_unless(in_array($field, ['is_featured_home', 'is_sidebar_highlight', 'status'], true), 404);

        if ($field === 'status') {
            $post->status = $post->status === Post::STATUS_PUBLISHED ? Post::STATUS_DRAFT : Post::STATUS_PUBLISHED;
            if ($post->status === Post::STATUS_PUBLISHED && ! $post->published_at) {
                $post->published_at = now();
            }
        } else {
            $post->{$field} = ! $post->{$field};
        }

        $post->save();

        return back()->with('success', 'Đã cập nhật bài viết.');
    }

    /** Upload ảnh chèn trực tiếp trong trình soạn thảo -> storage/app/public/uploads */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
        ], [], ['image' => 'Ảnh']);

        $path = $request->file('image')->store('uploads', 'public');

        return response()->json(['url' => '/storage/'.$path]);
    }

    /** Dữ liệu hợp lệ đã chuẩn hóa, không gồm file upload. */
    private function payload(PostRequest $request): array
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['banner_image']);

        // Editor trống thường trả về <p><br></p>
        $plain = trim(strip_tags((string) ($data['content'] ?? '')));
        if ($plain === '' && ! str_contains((string) ($data['content'] ?? ''), '<img')) {
            $data['content'] = null;
        }

        if ($data['status'] === Post::STATUS_PUBLISHED && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }
        if (blank($data['published_at'] ?? null)) {
            $data['published_at'] = null;
        }

        return $data;
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'bai-viet';
        $candidate = $base;
        $i = 2;

        while (Post::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }
}
