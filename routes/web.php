<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Trang đăng nhập
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

// Đăng xuất
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

// Trang chủ admin (demo, bạn custom lại nội dung)
Route::get('trang_chu', function () {
    if (!session('quan_tri')) {
        return redirect()->route('login');
    }
    return '<h2>Chào quản trị!</h2><a href="'.url('logout').'">Đăng xuất</a>';
});
Route::get('/', function () {
    return redirect('login');
});