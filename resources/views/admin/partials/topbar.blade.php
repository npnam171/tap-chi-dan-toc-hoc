<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-stone-200 bg-white px-4 sm:px-6">
    <div class="flex items-center gap-3">
        <button type="button" @click="open = true" class="rounded-lg p-2 text-stone-600 hover:bg-stone-100 lg:hidden" aria-label="Mở menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <h1 class="text-lg font-bold text-stone-900">@yield('title', 'Tổng quan')</h1>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light !px-3 !py-1.5 text-xs sm:text-sm">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6M20 4l-9 9M10 6H5v13h13v-5"/></svg>
            <span class="hidden sm:inline">Xem trang Client</span>
        </a>

        <span class="hidden text-sm font-semibold text-stone-700 md:inline">{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-primary !px-3 !py-1.5 text-xs sm:text-sm">Đăng xuất</button>
        </form>
    </div>
</header>
