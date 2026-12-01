{{-- Thẻ bài viết dùng cho trang chuyên mục và tìm kiếm. Biến: $post --}}
<article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:shadow-lg">
    <a href="{{ $post->url }}" class="block aspect-[16/10] overflow-hidden bg-stone-200">
        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col p-5">
        @if ($post->category)
            <a href="{{ $post->category->url }}" class="text-[11px] font-bold uppercase tracking-wider text-bronze">{{ $post->category->name }}</a>
        @endif
        <h3 class="mt-1.5 font-serif text-lg font-bold leading-snug text-stone-900">
            <a href="{{ $post->url }}" class="transition hover:text-wine">{{ $post->title }}</a>
        </h3>
        @if ($post->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ $post->excerpt }}</p>
        @endif
        <p class="mt-auto pt-4 text-xs text-stone-500">{{ $post->published_label }}</p>
    </div>
</article>
