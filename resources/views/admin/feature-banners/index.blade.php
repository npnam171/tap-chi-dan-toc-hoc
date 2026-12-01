@extends('admin.layouts.app')

@section('title', 'Feature banners')

@section('content')

<div class="mb-4 flex items-center justify-between gap-3">
    <p class="text-sm text-stone-500">Các banner toàn màn hình giữa trang chủ. Chữ căn trái: “chữ chính” đứng trên “chữ viết tay”; căn phải: ngược lại.</p>
    <a href="{{ route('admin.feature-banners.create') }}" class="btn btn-primary shrink-0">+ Thêm banner</a>
</div>

<div class="grid gap-4 lg:grid-cols-2">
    @forelse ($banners as $banner)
        <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-stone-200 {{ $banner->is_active ? '' : 'opacity-60' }}">
            <div class="relative">
                <img src="{{ $banner->background_url }}" alt="" loading="lazy" class="aspect-[2.4/1] w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-3 {{ $banner->text_position === 'left' ? 'left-4' : 'right-4 text-right' }}">
                    <p class="font-serif text-xl font-black uppercase text-gold">{{ $banner->main_title }}</p>
                    <p class="text-sm italic text-gold/90">{{ $banner->script_title }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-3 p-4">
                <div class="flex items-center gap-2 text-xs text-stone-500">
                    @include('admin.partials.toggle', [
                        'on' => $banner->is_active,
                        'action' => route('admin.feature-banners.toggle', $banner),
                        'label' => 'Bật/tắt hiển thị banner',
                    ])
                    {{ $banner->is_active ? 'Đang hiển thị' : 'Đang ẩn' }}
                    <span class="rounded-full bg-stone-100 px-2 py-0.5 font-semibold text-stone-600">#{{ $banner->sort_order }}</span>
                    <span class="rounded-full bg-stone-100 px-2 py-0.5 font-semibold text-stone-600">Chữ {{ $banner->text_position === 'left' ? 'trái' : 'phải' }}</span>
                </div>
                <div class="shrink-0 text-right">
                    <a href="{{ route('admin.feature-banners.edit', $banner) }}" class="text-sm font-semibold text-sky-700 hover:underline">Sửa</a>
                    <form method="POST" action="{{ route('admin.feature-banners.destroy', $banner) }}" class="ml-3 inline" onsubmit="return confirm('Xóa banner này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Xóa</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-xl bg-white py-12 text-center text-stone-500 ring-1 ring-stone-200">Chưa có banner nào.</p>
    @endforelse
</div>

@endsection
