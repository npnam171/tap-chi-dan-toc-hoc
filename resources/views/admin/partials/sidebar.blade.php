@php
    $menu = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Tổng quan', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Bài viết', 'icon' => 'M7 3h7l5 5v13H7V3zM14 3v5h5M10 13h6M10 17h6'],
        ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'label' => 'Chuyên mục', 'icon' => 'M3 7h6l2 2h10v10H3V7z'],
        ['route' => 'admin.slides.index', 'pattern' => 'admin.slides.*', 'label' => 'Hero slides', 'icon' => 'M4 5h16v14H4V5zM4 15l5-5 4 4 3-3 4 4'],
        ['route' => 'admin.feature-banners.index', 'pattern' => 'admin.feature-banners.*', 'label' => 'Feature banners', 'icon' => 'M4 6h16v12H4V6zM8 10h8M8 14h5'],
        ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'label' => 'Cấu hình website', 'icon' => 'M12 8.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7zM12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1'],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-ink text-stone-300 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
       :class="open ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-wine text-sm font-extrabold text-gold">DT</span>
        <div class="leading-tight">
            <p class="text-sm font-bold text-white">Tạp chí điện tử</p>
            <p class="text-[11px] uppercase tracking-wider text-stone-400">Quản trị nội dung</p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Menu quản trị">
        @foreach ($menu as $item)
            @php($active = request()->routeIs($item['pattern']))
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-wine text-white shadow' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ $active ? 'text-gold' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 p-4 text-xs text-stone-500">
        &copy; {{ date('Y') }} Tạp chí Dân tộc học &amp; Tôn giáo học
    </div>
</aside>
