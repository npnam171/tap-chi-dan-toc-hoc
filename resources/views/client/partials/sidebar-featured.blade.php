{{-- Cột "Tin nổi bật" — dữ liệu $sidebarPosts được nạp bởi View Composer (AppServiceProvider) --}}
<div class="side">
    <div class="side__head">
        <h2>Tin nổi bật</h2>
    </div>

    <ul class="side__list">
        @forelse ($sidebarPosts as $item)
            <li>
                <a href="{{ $item->url }}" class="side__item group">
                    <span class="side__thumb">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy">
                    </span>
                    <span class="side__text">
                        <span class="side__title">{{ $item->title }}</span>
                        @if ($item->author_name)
                            <span class="side__author">Tác giả: {{ $item->author_name }}</span>
                        @endif
                    </span>
                </a>
            </li>
        @empty
            <li class="text-sm text-stone-500">Chưa có tin nổi bật.</li>
        @endforelse
    </ul>
</div>
