<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;

// Trang chủ (cho tất cả)
Route::get('/', function () {
    return view('home');
})->name('home');

// Giỏ hàng
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add'); // AJAX thêm sản phẩm
Route::delete('/cart/remove/{id}', [CartController::class, 'removeAjax'])->name('cart.remove.ajax'); // AJAX xóa sản phẩm
Route::post('/cart/update/{id}', [CartController::class, 'updateAjax'])->name('cart.update.ajax'); // AJAX update số lượng
Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); // Trang giỏ hàng bình thường

// Đăng nhập / Đăng ký / Đăng xuất
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Xác minh email
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
    ->middleware(['throttle:6,1'])
    ->name('verification.send');

// Trang yêu cầu login + verify
Route::get('/home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

// Các trang tĩnh khác
Route::view('/product', 'product')->name('product');
Route::view('/product-detail', 'product-detail')->name('product-detail');
Route::view('/contact', 'contact')->name('contact');
Route::view('/blog', 'blog')->name('blog');
Route::view('/blog-detail', 'blog-detail')->name('blog-detail');
Route::view('/settings', 'settings')->name('settings');
Route::view('/orders', 'orders')->name('orders');

// Category
Route::get('/nu', [CategoryController::class, 'nu'])->name('category.nu');
Route::get('/nam', [CategoryController::class, 'nam'])->name('category.nam');
Route::get('/sale', [CategoryController::class, 'sale'])->name('category.sale');
Route::get('/bo-suu-tap', [CategoryController::class, 'collection'])->name('category.collection');
