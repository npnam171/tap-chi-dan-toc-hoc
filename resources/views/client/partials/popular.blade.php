{{-- Dải "Đọc nhiều" (trang chủ & cuối bài viết) — cần $popularPosts --}}
@if ($popularPosts->isNotEmpty())
    <section class="pop" x-data="popularCarousel({{ $popularPosts->count() }})">
        <div class="wrap">
            <div class="pop__head">
                <h2 class="pop__title">Đọc nhiều</h2>
                <span class="pop__line"></span>
            </div>

            {{-- Vuốt / kéo trái-phải để xem thêm (cuộn ngang có snap, không có nút bấm) --}}
            <div class="pop__viewport" x-ref="viewport"
                 @scroll.passive="onScroll()"
                 @pointerdown="onDown($event)" @pointermove.window="onMove($event)"
                 @pointerup.window="onUp()" @pointercancel.window="onUp()"
                 @click.capture="onClick($event)" @dragstart.prevent
                 tabindex="0" role="region" aria-label="Bài đọc nhiều, vuốt hoặc kéo sang trái/phải để xem thêm">
                <div class="pop__track" x-ref="track">
                    @foreach ($popularPosts as $item)
                        <div class="pop__item">
                            <a href="{{ $item->url }}" class="pop__card group" draggable="false">
                                <span class="pop__img block">
                                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy" draggable="false">
                                </span>
                                <span class="pop__text"><span>{{ $item->title }}</span></span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pop__dots" x-show="positions > 1">
                <template x-for="i in positions" :key="i">
                    <button type="button" @click="go(i - 1)" :aria-label="`Chuyển tới nhóm bài ${i}`"
                            class="pop__dot transition"
                            :class="index === i - 1 ? 'bg-wine' : 'bg-transparent hover:bg-wine/30'"></button>
                </template>
            </div>
        </div>
    </section>
@endif
