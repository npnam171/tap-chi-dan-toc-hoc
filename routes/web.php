<?php

use App\Http\Controllers\Client\CategoryController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\PostController;
use App\Http\Controllers\Client\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route giao diện người đọc (Client)
|--------------------------------------------------------------------------
| Route quản trị nằm ở routes/admin.php (prefix /admin).
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');
Route::get('/chuyen-muc/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/bai-viet/{slug}', [PostController::class, 'show'])->name('post.show');
Route::get('/tim-kiem', [SearchController::class, 'index'])->name('search');
