@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-center gap-1.5" role="navigation" aria-label="Phân trang">
        {{-- Trang trước --}}
        @if ($paginator->onFirstPage())
            <span class="flex h-10 min-w-10 items-center justify-center rounded-md border border-stone-300 px-3 text-sm text-stone-400">&lsaquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="flex h-10 min-w-10 items-center justify-center rounded-md border border-stone-300 bg-white px-3 text-sm text-stone-700 transition hover:border-wine hover:text-wine">&lsaquo;</a>
        @endif

        {{-- Các số trang --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="flex h-10 min-w-10 items-center justify-center px-2 text-sm text-stone-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex h-10 min-w-10 items-center justify-center rounded-md bg-wine px-3 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="flex h-10 min-w-10 items-center justify-center rounded-md border border-stone-300 bg-white px-3 text-sm text-stone-700 transition hover:border-wine hover:text-wine">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Trang sau --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="flex h-10 min-w-10 items-center justify-center rounded-md border border-stone-300 bg-white px-3 text-sm text-stone-700 transition hover:border-wine hover:text-wine">&rsaquo;</a>
        @else
            <span class="flex h-10 min-w-10 items-center justify-center rounded-md border border-stone-300 px-3 text-sm text-stone-400">&rsaquo;</span>
        @endif
    </nav>
@endif
