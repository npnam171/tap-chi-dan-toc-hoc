@extends('client.layouts.app')

@section('title', 'Giới thiệu')

@section('content')

<section class="bg-wine px-4 py-12 text-center sm:py-16">
    <p class="font-script text-5xl text-gold sm:text-6xl">Về chúng tôi</p>
    <h1 class="mt-1 font-serif text-4xl font-black uppercase text-gold sm:text-5xl">Giới thiệu</h1>
</section>

<section class="bg-white py-10 sm:py-14">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <div class="article-content prose prose-stone max-w-none scroll-smooth">
            {!! $content !!}
        </div>
    </div>
</section>

@endsection
