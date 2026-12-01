@extends('client.layouts.app')

@section('content')

{{-- 1. HERO SLIDER --}}
@if ($slides->isNotEmpty())
    <section
        x-data="heroSlider({{ $slides->count() }})"
        @mouseenter="pause()" @mouseleave="play()"
        class="group relative overflow-hidden bg-stone-900"
        aria-roledescription="carousel" aria-label="Ảnh nổi bật"
    >
        <div class="hero__frame">
            @foreach ($slides as $i => $slide)
                <div class="absolute inset-0 transition-opacity duration-700"
                     :class="current === {{ $i }} ? 'z-10 opacity-100' : 'z-0 opacity-0'"
                     :aria-hidden="(current !== {{ $i }}).toString()">
                    @if ($slide->link_url)<a href="{{ $slide->link_url }}" class="block h-full w-full">@endif
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}"
                             class="h-full w-full object-cover" @if ($i > 0) loading="lazy" @endif>
                    @if ($slide->link_url)</a>@endif
                </div>
            @endforeach
        </div>

        @if ($slides->count() > 1)
            <button type="button" @click="prev()" aria-label="Ảnh trước"
                    class="absolute left-3 top-1/2 z-20 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur transition hover:bg-black/60 sm:flex lg:opacity-0 lg:group-hover:opacity-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 5-7 7 7 7"/></svg>
            </button>
            <button type="button" @click="next()" aria-label="Ảnh sau"
                    class="absolute right-3 top-1/2 z-20 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur transition hover:bg-black/60 sm:flex lg:opacity-0 lg:group-hover:opacity-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </button>

            <div class="hero__dots">
                @foreach ($slides as $i => $slide)
                    <button type="button" @click="go({{ $i }})" aria-label="Chuyển tới ảnh {{ $i + 1 }}"
                            class="hero__dot"
                            :class="current === {{ $i }} ? 'bg-white' : 'bg-transparent hover:bg-white/50'"></button>
                @endforeach
            </div>
        @endif
    </section>
@endif

{{-- 2. TIN CHÍNH + SIDEBAR TIN NỔI BẬT --}}
<section class="home-main">
    <div class="wrap home-grid">
        <div class="feature-list">
            @foreach ($featuredPosts as $post)
                <a href="{{ $post->url }}" class="feature-card group">
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" @if (! $loop->first) loading="lazy" @endif>
                    <span class="feature-card__shade"></span>
                    <span class="feature-card__body">
                        <span class="feature-card__title">{{ $post->title }}</span>
                        <span class="more-link">
                            Xem thêm
                            <svg viewBox="0 0 26 13" fill="currentColor" aria-hidden="true"><path d="M0 0l7 6.5L0 13zM9 0l7 6.5L9 13zM18 0l7.5 6.5L18 13z"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>

        <aside>
            @include('client.partials.sidebar-featured')
        </aside>
    </div>
</section>

{{-- 3. FEATURE BANNERS --}}
@foreach ($banners as $banner)
    @php($isLeft = $banner->text_position === 'left')
    <section class="feat-banner {{ $isLeft ? 'feat-banner--left' : 'feat-banner--right' }}">
        <img src="{{ $banner->background_url }}" alt="" loading="lazy" class="feat-banner__img">
        <div class="feat-banner__shade"></div>

        <div class="feat-banner__text">
            @if ($isLeft)
                <h2>{{ $banner->main_title }}</h2>
                @if ($banner->script_title)
                    <p class="feat-banner__script">{{ $banner->script_title }}</p>
                @endif
            @else
                @if ($banner->script_title)
                    <p class="feat-banner__script">{{ $banner->script_title }}</p>
                @endif
                <h2>{{ $banner->main_title }}</h2>
            @endif

            @if ($banner->subtitle)
                <p class="feat-banner__sub">{{ $banner->subtitle }}</p>
            @endif
            @if ($banner->description)
                <p class="feat-banner__quote">“{{ $banner->description }}”</p>
            @endif
            @if ($banner->link_url)
                <p class="feat-banner__more">
                    <a href="{{ $banner->link_url }}" class="more-link transition hover:text-gold">
                        Xem thêm
                        <svg viewBox="0 0 26 13" fill="currentColor" aria-hidden="true"><path d="M0 0l7 6.5L0 13zM9 0l7 6.5L9 13zM18 0l7.5 6.5L18 13z"/></svg>
                    </a>
                </p>
            @endif
        </div>
    </section>
@endforeach

{{-- 4. ĐỌC NHIỀU --}}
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

@endsection
