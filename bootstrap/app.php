<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Toàn bộ route Admin: prefix /admin, name prefix admin.
            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Chạy sau proxy của Render (HTTPS): tin tưởng header X-Forwarded-*
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'is_admin' => EnsureUserIsAdmin::class,
        ]);

        // Chỉ có một form đăng nhập (admin) nên khách chưa đăng nhập luôn được đưa về đó.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
