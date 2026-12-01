@extends('client.layouts.app')

@section('title', $category->name)
@section('description', $category->description ?: 'Các bài viết thuộc chuyên mục '.$category->name)

@section('content')

<section class="bg-wine px-4 py-12 text-center sm:py-16">
    <p class="font-script text-5xl text-gold sm:text-6xl">Chuyên mục</p>
    <h1 class="mt-1 font-serif text-4xl font-black uppercase text-gold sm:text-5xl">{{ $category->name }}</h1>
    @if ($category->description)
        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-white/80">{{ $category->description }}</p>
    @endif
</section>

<section class="bg-cream py-10 sm:py-14">
    <div class="mx-auto max-w-[1240px] px-4 sm:px-6">
        @if ($posts->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @include('client.partials.post-card', ['post' => $post])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links('client.partials.pagination') }}
            </div>
        @else
            <p class="py-16 text-center text-stone-500">Chuyên mục này chưa có bài viết nào.</p>
        @endif
    </div>
</section>

@endsection
