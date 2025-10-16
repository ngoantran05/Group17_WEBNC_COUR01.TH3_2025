<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Đây là nơi bạn đăng ký các route web cho ứng dụng.
| Các route này sẽ được tải bởi RouteServiceProvider.
|
*/

Route::resource('news', NewsController::class);
// Cho phép bình luận (chưa đăng nhập vẫn được)
Route::post('news/{news}/comments', [CommentController::class, 'store'])
    ->name('news.comments.store');
Route::get('/', function () {
    return redirect()->route('login');
});

// Route cho phần News hiển thị bài viết chi tiết
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');

// Route xử lý bình luận
Route::post('/news/{news}/comments', [CommentController::class, 'store'])->name('comments.store');

// Dashboard & Profile (mặc định của Laravel Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
