<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// Trang chủ → chuyển về danh sách bài viết
Route::get('/', fn() => redirect()->route('articles.index'));

// Các route công khai: xem danh sách và xem chi tiết bài viết
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show']);

// Các route yêu cầu đăng nhập: tạo bài viết
Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)
        ->only(['create', 'store']);

    // Hồ sơ người dùng (Breeze mặc định)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dashboard mẫu (tùy chọn, nếu bạn dùng Breeze có sẵn)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Import route auth (login, register, forgot password, v.v.)
require __DIR__ . '/auth.php';
