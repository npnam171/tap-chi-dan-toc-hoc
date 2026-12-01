<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Đăng nhập quản trị</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap&subset=vietnamese" rel="stylesheet">

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-ink bg-gradient-to-br from-ink via-ink to-wine px-4 py-10">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-wine text-lg font-extrabold text-gold shadow-lg">DT</span>
            <h1 class="mt-4 text-xl font-extrabold uppercase leading-tight tracking-tight text-gold">Dân tộc học<br>&amp; Tôn giáo học</h1>
            <p class="mt-1 text-sm text-stone-400">Đăng nhập khu vực quản trị</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
            @csrf

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input" placeholder="admin@tapchi.vn">
            </div>

            <div>
                <label for="password" class="form-label">Mật khẩu</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="form-input" placeholder="••••••••">
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                Ghi nhớ đăng nhập
            </label>

            <button type="submit" class="btn btn-primary w-full !py-2.5">Đăng nhập</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-400">
            <a href="{{ route('home') }}" class="hover:text-gold">&larr; Về trang chủ</a>
        </p>
    </div>
</body>
</html>
