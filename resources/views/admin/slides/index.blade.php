@extends('admin.layouts.app')

@section('title', 'Hero slides')

@section('content')

<div class="mb-4 flex items-center justify-between gap-3">
    <p class="text-sm text-stone-500">Ảnh lớn chạy ngay dưới thanh menu trang chủ. Khuyến nghị ảnh ngang tỉ lệ ~4:1 (VD 2400×560px).</p>
    <a href="{{ route('admin.slides.create') }}" class="btn btn-primary shrink-0">+ Thêm slide</a>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @forelse ($slides as $slide)
        <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200 {{ $slide->is_active ? '' : 'opacity-60' }}">
            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" loading="lazy" class="aspect-[1920/658] w-full object-cover" style="object-position: 50% {{ (int) ($slide->focus_y ?? 72) }}%">
            <div class="space-y-3 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-stone-900">{{ $slide->title ?: 'Không có tiêu đề' }}</h2>
                        <p class="truncate text-xs text-stone-500">{{ $slide->link_url ?: 'Không có liên kết' }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-stone-100 px-2 py-0.5 text-xs font-semibold text-stone-600">#{{ $slide->sort_order }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-stone-100 pt-3">
                    <div class="flex items-center gap-2 text-xs text-stone-500">
                        @include('admin.partials.toggle', [
                            'on' => $slide->is_active,
                            'action' => route('admin.slides.toggle', $slide),
                            'label' => 'Bật/tắt hiển thị slide',
                        ])
                        {{ $slide->is_active ? 'Đang hiển thị' : 'Đang ẩn' }}
                    </div>
                    <div class="text-right">
                        <a href="{{ route('admin.slides.edit', $slide) }}" class="text-sm font-semibold text-sky-700 hover:underline">Sửa</a>
                        <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" class="ml-3 inline" onsubmit="return confirm('Xóa slide này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-xl bg-white py-12 text-center text-stone-500 ring-1 ring-stone-200">Chưa có slide nào.</p>
    @endforelse
</div>

@endsection
