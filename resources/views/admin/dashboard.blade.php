@extends('admin.layouts.app')

@section('title', 'Tổng quan')

@section('content')

@php
    $cards = [
        ['label' => 'Tổng bài viết', 'value' => $stats['total'], 'color' => 'bg-wine/10 text-wine'],
        ['label' => 'Đã xuất bản', 'value' => $stats['published'], 'color' => 'bg-emerald-100 text-emerald-700'],
        ['label' => 'Bản nháp', 'value' => $stats['draft'], 'color' => 'bg-amber-100 text-amber-700'],
        ['label' => 'Tổng lượt xem', 'value' => $stats['views'], 'color' => 'bg-sky-100 text-sky-700'],
    ];
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $card)
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-semibold {{ $card['color'] }}">{{ $card['label'] }}</span>
            <p class="mt-3 text-3xl font-extrabold text-stone-900">{{ number_format($card['value'], 0, ',', '.') }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <section class="rounded-xl bg-white shadow-sm ring-1 ring-stone-200">
        <header class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
            <h2 class="font-bold text-stone-900">Top 5 bài đọc nhiều nhất</h2>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-wine hover:underline">Tất cả bài viết</a>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                    <tr><th class="px-5 py-2.5">Bài viết</th><th class="px-3 py-2.5 text-right">Lượt xem</th></tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($topPosts as $post)
                        <tr>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-medium text-stone-900 hover:text-wine">{{ $post->title }}</a>
                                <p class="text-xs text-stone-500">{{ $post->category?->name }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold">{{ number_format($post->views, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-5 py-8 text-center text-stone-500">Chưa có bài viết.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl bg-white shadow-sm ring-1 ring-stone-200">
        <header class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
            <h2 class="font-bold text-stone-900">5 bài mới cập nhật</h2>
            <a href="{{ route('admin.posts.create') }}" class="text-sm font-semibold text-wine hover:underline">+ Thêm bài viết</a>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                    <tr><th class="px-5 py-2.5">Bài viết</th><th class="px-3 py-2.5">Trạng thái</th><th class="px-3 py-2.5 text-right">Cập nhật</th></tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($latestPosts as $post)
                        <tr>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-medium text-stone-900 hover:text-wine">{{ $post->title }}</a>
                            </td>
                            <td class="px-3 py-3">
                                @if ($post->status === 'published')
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Đã xuất bản</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">Bản nháp</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right text-xs text-stone-500">{{ $post->updated_at?->format('H:i d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-stone-500">Chưa có bài viết.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@endsection
