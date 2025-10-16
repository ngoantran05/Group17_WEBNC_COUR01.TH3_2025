<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

// Trang chủ → tự động chuyển sang danh sách tin tức
Route::get('/', function () {
    return redirect()->route('news.index');
})->name('home');

// Tất cả route liên quan đến News
Route::resource('news', NewsController::class);
