@extends('admin.layouts.app')

@section('title', 'Bài viết')

@section('content')

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tiêu đề, bút danh..." class="form-input !w-full sm:!w-64">
        <select name="category_id" class="form-select !w-full sm:!w-48">
            <option value="">Tất cả chuyên mục</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select !w-full sm:!w-40">
            <option value="">Mọi trạng thái</option>
            <option value="published" @selected(request('status') === 'published')>Đã xuất bản</option>
            <option value="draft" @selected(request('status') === 'draft')>Bản nháp</option>
        </select>
        <button type="submit" class="btn btn-light">Lọc</button>
        @if (request()->hasAny(['q', 'category_id', 'status']))
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-stone-500 hover:text-wine">Xóa lọc</a>
        @endif
    </form>

    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Thêm bài viết</a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Bài viết</th>
                    <th class="px-3 py-3">Chuyên mục</th>
                    <th class="px-3 py-3 text-right">Lượt xem</th>
                    <th class="px-3 py-3 text-center">Xuất bản</th>
                    <th class="px-3 py-3 text-center" title="Hiển thị 2 khối ảnh lớn ở trang chủ">Trang chủ</th>
                    <th class="px-3 py-3 text-center" title="Hiển thị ở cột Tin nổi bật">Nổi bật</th>
                    <th class="px-4 py-3 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($posts as $post)
                    <tr class="hover:bg-stone-50/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $post->thumbnail_url }}" alt="" class="h-12 w-16 shrink-0 rounded object-cover ring-1 ring-stone-200" loading="lazy">
                                <div class="min-w-0">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="line-clamp-2 font-semibold text-stone-900 hover:text-wine">{{ $post->title }}</a>
                                    <p class="truncate text-xs text-stone-500">
                                        {{ $post->author_name ? 'Bút danh: '.$post->author_name.' · ' : '' }}{{ $post->published_at?->format('H:i d/m/Y') ?? 'Chưa đặt ngày' }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-stone-600">{{ $post->category?->name }}</td>
                        <td class="whitespace-nowrap px-3 py-3 text-right font-medium">{{ number_format($post->views, 0, ',', '.') }}</td>
                        <td class="px-3 py-3 text-center">
                            @include('admin.partials.toggle', [
                                'on' => $post->status === 'published',
                                'action' => route('admin.posts.toggle', [$post, 'status']),
                                'label' => $post->status === 'published' ? 'Chuyển về bản nháp' : 'Xuất bản bài viết',
                            ])
                        </td>
                        <td class="px-3 py-3 text-center">
                            @include('admin.partials.toggle', [
                                'on' => $post->is_featured_home,
                                'action' => route('admin.posts.toggle', [$post, 'is_featured_home']),
                                'label' => 'Bật/tắt hiển thị ở khối ảnh lớn trang chủ',
                            ])
                        </td>
                        <td class="px-3 py-3 text-center">
                            @include('admin.partials.toggle', [
                                'on' => $post->is_sidebar_highlight,
                                'action' => route('admin.posts.toggle', [$post, 'is_sidebar_highlight']),
                                'label' => 'Bật/tắt hiển thị ở cột Tin nổi bật',
                            ])
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('post.show', $post->slug) }}" target="_blank" rel="noopener" class="text-sm font-semibold text-stone-500 hover:text-wine">Xem</a>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="ml-3 text-sm font-semibold text-sky-700 hover:underline">Sửa</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="ml-3 inline" onsubmit="return confirm('Xóa bài viết này? Hành động không thể hoàn tác.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center text-stone-500">Không có bài viết nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">
    {{ $posts->links('admin.partials.pagination') }}
</div>

@endsection
