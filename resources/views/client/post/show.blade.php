@extends('client.layouts.app')

@section('title', $post->title)
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags($post->excerpt ?: (string) $post->content)), 160))

@push('head')
    <meta property="og:image" content="{{ $post->banner_url }}">
@endpush

@section('content')

{{-- HERO BANNER BÀI VIẾT --}}
<section class="art-hero">
    <img src="{{ $post->banner_url }}" alt="{{ $post->title }}">
    <div class="art-hero__shade" aria-hidden="true"></div>
    @if ($post->hero_script_title || $post->hero_main_title)
        <div class="art-hero__text">
            @if ($post->hero_script_title)
                <p class="art-hero__script">{{ $post->hero_script_title }}</p>
            @endif
            @if ($post->hero_main_title)
                <p class="art-hero__main">{{ $post->hero_main_title }}</p>
            @endif
        </div>
    @endif
</section>

{{-- NỘI DUNG --}}
<div class="wrap art-grid">
    <article>
        <h1 class="art-title">{{ $post->title }}</h1>

        <div class="art-meta">
            <time datetime="{{ optional($post->published_at)->toIso8601String() }}">{{ $post->published_label }}</time>
            <span>{{ number_format($post->views, 0, ',', '.') }} lượt xem</span>
            @if ($post->category)
                <a href="{{ $post->category->url }}" class="font-semibold text-wine hover:underline">{{ $post->category->name }}</a>
            @endif
            @unless ($post->isPublished())
                <span class="rounded bg-amber-100 px-2 py-0.5 font-semibold text-amber-800">Bản xem trước (chưa xuất bản)</span>
            @endunless
        </div>

        <div class="article-content art-body">
            {!! $post->content !!}
        </div>

        @if ($post->author_name)
            <p class="art-sign">{{ $post->author_name }}</p>
        @endif
    </article>

    <aside class="art-aside">
        <div>
            @include('client.partials.sidebar-featured')
        </div>
    </aside>
</div>

@endsection
