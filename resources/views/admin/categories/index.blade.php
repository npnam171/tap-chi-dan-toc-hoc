@extends('admin.layouts.app')

@section('title', 'Chuyên mục')

@section('content')

<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-stone-500">Chuyên mục có bật “Hiện trên menu” sẽ xuất hiện trên thanh menu của trang chủ theo thứ tự tăng dần.</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary shrink-0">+ Thêm chuyên mục</a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Thứ tự</th>
                    <th class="px-3 py-3">Tên chuyên mục</th>
                    <th class="px-3 py-3">Slug</th>
                    <th class="px-3 py-3 text-center">Menu (header)</th>
                    <th class="px-3 py-3 text-center">Footer</th>
                    <th class="px-3 py-3 text-right">Số bài</th>
                    <th class="px-4 py-3 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($categories as $category)
                    <tr class="hover:bg-stone-50/60">
                        <td class="px-4 py-3 font-medium">{{ $category->sort_order }}</td>
                        <td class="px-3 py-3 font-semibold text-stone-900">{{ $category->name }}</td>
                        <td class="px-3 py-3 text-stone-500">{{ $category->slug }}</td>
                        <td class="px-3 py-3 text-center">
                            @if ($category->show_in_menu)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Có</span>
                            @else
                                <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs font-semibold text-stone-500">Không</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-center">
                            @if ($category->show_in_footer)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Có</span>
                            @else
                                <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs font-semibold text-stone-500">Không</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-right">{{ $category->posts_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm font-semibold text-sky-700 hover:underline">Sửa</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="ml-3 inline" onsubmit="return confirm('Xóa chuyên mục này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-stone-500">Chưa có chuyên mục nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
