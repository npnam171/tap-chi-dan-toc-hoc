<header
    x-data="{ mobile: false, search: false }"
    x-init="$watch('search', value => value && $nextTick(() => $refs.q && $refs.q.focus()))"
    @keydown.escape.window="search = false; mobile = false"
    class="site-header"
>
    <div class="site-bar">
        {{-- Logo (vector lấy từ file thiết kế) --}}
        <a href="{{ route('home') }}" class="site-logo shrink-0" aria-label="{{ $siteName }}">
            <img src="{{ asset('images/logo-header.svg') }}" alt="{{ $siteName }}" width="260" height="48">
        </a>

        {{-- Menu desktop --}}
        <nav class="site-nav" aria-label="Menu chính">
            @foreach ($menuCategories as $menuItem)
                <a href="{{ $menuItem->url }}">{{ $menuItem->name }}</a>
            @endforeach

            <button type="button" @click="search = !search" class="transition" aria-label="Tìm kiếm" :aria-expanded="search.toString()">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <circle cx="11" cy="11" r="7.5"/><path stroke-linecap="round" d="m20.5 20.5-4-4"/>
                </svg>
            </button>
        </nav>

        {{-- Nút mobile --}}
        <div class="flex items-center gap-3 md:hidden">
            <button type="button" @click="search = !search; mobile = false" class="p-1 text-white" aria-label="Tìm kiếm">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
            </button>
            <button type="button" @click="mobile = !mobile; search = false" class="p-1 text-white" aria-label="Mở menu" :aria-expanded="mobile.toString()">
                <svg x-show="!mobile" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg x-show="mobile" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Ô tìm kiếm --}}
    <div x-show="search" x-cloak x-transition.opacity class="border-t border-white/15 bg-wine-light">
        <form action="{{ route('search') }}" method="GET" class="mx-auto flex max-w-[1920px] items-center gap-3 px-4 py-3 sm:px-6">
            <input x-ref="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nhập từ khóa cần tìm..."
                   class="w-full rounded-full border border-white/30 bg-white/10 px-5 py-2 text-sm text-white placeholder-white/60 outline-none focus:border-gold">
            <button type="submit" class="shrink-0 rounded-full bg-gold px-5 py-2 text-sm font-semibold text-wine transition hover:bg-bronze">Tìm</button>
        </form>
    </div>

    {{-- Menu mobile --}}
    <nav x-show="mobile" x-cloak x-transition class="border-t border-white/15 bg-wine-light md:hidden" aria-label="Menu di động">
        <ul class="mx-auto max-w-[1920px] divide-y divide-white/10 px-4 sm:px-6">
            @foreach ($menuCategories as $menuItem)
                <li>
                    <a href="{{ $menuItem->url }}" class="block py-3 text-sm font-medium uppercase tracking-wide hover:text-gold">{{ $menuItem->name }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
</header>
