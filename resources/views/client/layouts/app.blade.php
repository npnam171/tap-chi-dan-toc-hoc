@php
    $siteName = $settings['site_name'] ?? config('app.name');

    $defaultDescription = 'Tạp chí điện tử '.$siteName.' – nghiên cứu, giới thiệu và lan tỏa các giá trị văn hóa, tín ngưỡng của các dân tộc Việt Nam.';
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | @endif{{ $siteName }}</title>
    <meta name="description" content="@yield('description', e($defaultDescription))">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@hasSection('title')@yield('title')@else{{ $siteName }}@endif">
    <meta property="og:type" content="website">
    @stack('head')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-ink antialiased">
    @include('client.partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('client.partials.footer')

    @stack('scripts')
</body>
</html>
