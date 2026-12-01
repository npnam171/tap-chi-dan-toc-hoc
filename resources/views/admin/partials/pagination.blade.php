@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-center gap-1" role="navigation" aria-label="Phân trang">
        @if ($paginator->onFirstPage())
            <span class="flex h-9 min-w-9 items-center justify-center rounded-md border border-stone-200 px-2.5 text-sm text-stone-300">&lsaquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-9 min-w-9 items-center justify-center rounded-md border border-stone-300 bg-white px-2.5 text-sm hover:border-wine hover:text-wine">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-sm text-stone-400">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-md bg-wine px-2.5 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="flex h-9 min-w-9 items-center justify-center rounded-md border border-stone-300 bg-white px-2.5 text-sm hover:border-wine hover:text-wine">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-9 min-w-9 items-center justify-center rounded-md border border-stone-300 bg-white px-2.5 text-sm hover:border-wine hover:text-wine">&rsaquo;</a>
        @else
            <span class="flex h-9 min-w-9 items-center justify-center rounded-md border border-stone-200 px-2.5 text-sm text-stone-300">&rsaquo;</span>
        @endif
    </nav>
@endif
