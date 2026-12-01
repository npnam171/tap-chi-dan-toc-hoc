<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeatureBannerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route quản trị (Admin)
|--------------------------------------------------------------------------
| Được nạp trong bootstrap/app.php với prefix "admin" và name prefix "admin.".
| Trang đăng nhập phải public; mọi route còn lại được bảo vệ bởi ['auth', 'is_admin'].
*/

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Bài viết
    Route::post('posts/upload-image', [PostController::class, 'uploadImage'])->name('posts.upload-image');
    Route::patch('posts/{post}/toggle/{field}', [PostController::class, 'toggle'])->name('posts.toggle');
    Route::resource('posts', PostController::class)->except('show');

    // Chuyên mục
    Route::resource('categories', CategoryController::class)->except('show');

    // Hero slides
    Route::patch('slides/{slide}/toggle', [SlideController::class, 'toggle'])->name('slides.toggle');
    Route::resource('slides', SlideController::class)->except('show');

    // Feature banners
    Route::patch('feature-banners/{banner}/toggle', [FeatureBannerController::class, 'toggle'])->name('feature-banners.toggle');
    Route::resource('feature-banners', FeatureBannerController::class)
        ->except('show')
        ->parameters(['feature-banners' => 'banner']);

    // Cấu hình website
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
