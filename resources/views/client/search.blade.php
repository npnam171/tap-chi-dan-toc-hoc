@extends('client.layouts.app')

@section('title', $keyword !== '' ? 'Tìm kiếm: '.$keyword : 'Tìm kiếm')

@section('content')

<section class="bg-wine px-4 py-12 text-center sm:py-14">
    <h1 class="font-serif text-3xl font-black uppercase text-gold sm:text-4xl">Tìm kiếm</h1>

    <form action="{{ route('search') }}" method="GET" class="mx-auto mt-6 flex max-w-xl items-center gap-3">
        <input type="search" name="q" value="{{ $keyword }}" placeholder="Nhập từ khóa cần tìm..." required
               class="w-full rounded-full border border-white/30 bg-white/10 px-5 py-2.5 text-sm text-white placeholder-white/60 outline-none focus:border-gold">
        <button type="submit" class="shrink-0 rounded-full bg-gold px-6 py-2.5 text-sm font-semibold text-wine transition hover:bg-bronze">Tìm</button>
    </form>
</section>

<section class="bg-cream py-10 sm:py-14">
    <div class="mx-auto max-w-[1240px] px-4 sm:px-6">
        @if ($keyword === '')
            <p class="py-16 text-center text-stone-500">Hãy nhập từ khóa để tìm bài viết.</p>
        @elseif ($posts->isEmpty())
            <p class="py-16 text-center text-stone-500">Không tìm thấy bài viết nào phù hợp với “<strong>{{ $keyword }}</strong>”.</p>
        @else
            <p class="mb-6 text-sm text-stone-600">Tìm thấy <strong>{{ $posts->total() }}</strong> bài viết cho “<strong>{{ $keyword }}</strong>”.</p>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @include('client.partials.post-card', ['post' => $post])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links('client.partials.pagination') }}
            </div>
        @endif
    </div>
</section>

@endsection
