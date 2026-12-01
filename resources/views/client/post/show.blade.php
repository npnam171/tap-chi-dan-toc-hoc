@extends('client.layouts.app')

@section('title', $post->title)
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags($post->excerpt ?: (string) $post->content)), 160))

@push('head')
    <meta property="og:image" content="{{ $post->banner_url }}">
@endpush

@php
    $settings = \App\Models\Setting::allCached();
    $layout = in_array($post->layout, ['hero', 'banner'], true) ? $post->layout : 'plain';
    $time = optional($post->published_at);
    // Mặc định: quảng cáo Jollibee (khi chưa cấu hình). Xóa ảnh trong Cài đặt => ẩn khối quảng cáo.
    $adImage = array_key_exists('ad_image', $settings) ? $settings['ad_image'] : 'images/demo/ad-jollibee.jpg';
    $adUrl = \App\Support\Media::url($adImage, null);
    $showAd = ($settings['show_ad'] ?? '1') !== '0' && filled($adImage);
    $adLink = filled($settings['ad_url'] ?? null)
        ? $settings['ad_url']
        : ($adImage === 'images/demo/ad-jollibee.jpg' ? 'https://jollibee.com.vn/' : '');
@endphp

@section('content')
<div class="art-page art-page--{{ $layout }}">

@if ($layout === 'hero')
    {{-- HERO LỚN: ảnh toàn khung, mờ dần xuống nền kem, chữ nghệ thuật ở giữa --}}
    <section class="art-big">
        <img src="{{ $post->banner_url }}" alt="{{ $post->title }}" class="art-big__img">
        <div class="art-big__fade" aria-hidden="true"></div>
        <div class="art-big__text">
            @if ($post->hero_script_title)
                {{-- Chữ nghệ thuật uốn cong (FzAghita) theo thiết kế --}}
                <p class="art-big__script" aria-label="{{ $post->hero_script_title }}">
                    <svg viewBox="0 0 1920 210" role="presentation" aria-hidden="true" focusable="false">
                        <path id="art-arc" d="M 760 145 A 470 470 0 0 1 1160 145" fill="none"/>
                        <text><textPath href="#art-arc" startOffset="50%" text-anchor="middle">{{ mb_strtoupper($post->hero_script_title) }}</textPath></text>
                    </svg>
                </p>
            @endif
            @if ($post->hero_main_title)
                <p class="art-big__main">{{ $post->hero_main_title }}</p>
            @endif
            <h1 class="art-big__sub">{{ $post->title }}</h1>
        </div>
    </section>

    <div class="art-byline">
        <p><em>Bài viết</em><span>{{ $post->author_name ?: 'Ban biên tập' }}</span></p>
        <time datetime="{{ $time?->toIso8601String() }}">{{ $time?->format('G:i d/m/Y') }}</time>
        @if ($post->designer_name)
            <p><em>Thiết kế</em><span>{{ $post->designer_name }}</span></p>
        @endif
    </div>
@elseif ($layout === 'banner')
    {{-- BANNER: dải ảnh phía trên mờ dần, tiêu đề lớn bên dưới --}}
    <section class="art-strip">
        <img src="{{ $post->banner_url }}" alt="" class="art-strip__img">
        <div class="art-strip__fade" aria-hidden="true"></div>
    </section>
    <div class="art-head art-head--banner">
        <h1 class="art-head__title">{{ $post->title }}</h1>
        <div class="art-head__side">
            @if ($post->excerpt)<p class="art-head__excerpt">{{ \Illuminate\Support\Str::limit($post->excerpt, 150) }}</p>@endif
            <p class="art-head__meta">
                <span>Bài viết: {{ $post->author_name ?: 'Ban biên tập' }}</span>
                @if ($post->designer_name)<span>Thiết kế: {{ $post->designer_name }}</span>@endif
                <time datetime="{{ $time?->toIso8601String() }}">{{ $time?->format('g:i A d-m-Y') }}</time>
            </p>
        </div>
    </div>
@else
    {{-- THƯỜNG: tiêu đề chữ lớn + dòng giờ / tác giả --}}
    <div class="art-head">
        <h1 class="art-head__title {{ $post->is_featured_home ? 'art-head__title--caps' : '' }}">{{ $post->title }}</h1>
    </div>
@endif

{{-- NỘI DUNG --}}
<div class="art-grid">
    <article>
        @if ($layout === 'plain')
            <p class="art-meta-row">
                <time datetime="{{ $time?->toIso8601String() }}">{{ $time?->format('g:i A j-n-Y') }}</time>
                @if ($post->author_name)<span>Tác giả: {{ $post->author_name }}</span>@endif
            </p>
        @endif

        @unless ($post->isPublished())
            <p class="mb-4 inline-block rounded bg-amber-100 px-2 py-0.5 text-sm font-semibold text-amber-800">Bản xem trước (chưa xuất bản)</p>
        @endunless

        <div class="article-content art-body">
            {!! $post->content !!}
        </div>

        <div class="art-end" x-data="{ copied: false }">
            <span>Theo <b>{{ $post->source_name ?: $post->author_name ?: 'Ban biên tập' }}</b></span>
            <time datetime="{{ $time?->toIso8601String() }}">{{ $time?->format('g:i A j/n/Y') }}</time>
            <button type="button"
                    @click="navigator.clipboard && navigator.clipboard.writeText(@js($post->url)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })"
                    x-text="copied ? 'Đã sao chép' : 'Copy link'">Copy link</button>
        </div>
    </article>

    <aside class="art-aside">
        @include('client.partials.sidebar-featured')

        @if ($showAd)
            <div class="art-ad">
                @if ($adLink)<a href="{{ $adLink }}" target="_blank" rel="noopener sponsored">@endif
                    <img src="{{ $adUrl }}" alt="Quảng cáo" loading="lazy">
                @if ($adLink)</a>@endif
            </div>
        @endif
    </aside>
</div>

{{-- ĐỌC NHIỀU --}}
@include('client.partials.popular')

</div>
@endsection
