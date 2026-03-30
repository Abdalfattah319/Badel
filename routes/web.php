<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SwapRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

// عرض جميع السلع
Route::get('/items', [HomeController::class, 'allItems'])->name('items.index');

// البحث عن السلع
Route::get('/search', [HomeController::class, 'search'])->name('items.search');

// المسارات المحمية (تتطلب تسجيل الدخول)
Route::middleware(['auth'])->group(function () {
    
    // إدارة السلع
    Route::get('/items/create', [HomeController::class, 'create'])->name('items.create');
    Route::post('/items', [HomeController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [HomeController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [HomeController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [HomeController::class, 'destroy'])->name('items.destroy');
});

// عرض تفاصيل سلعة واحدة (خارج middleware للسماح للجميع بالعرض)
Route::get('/items/{item}', [HomeController::class, 'show'])->name('items.show');

// المسارات المحمية (تتطلب تسجيل الدخول)
Route::middleware(['auth'])->group(function () {
    
    // طلبات التبادل
    Route::get('/swaps', [SwapRequestController::class, 'index'])->name('swaps.index');
    Route::get('/swaps/create/{item}', [SwapRequestController::class, 'create'])->name('swaps.create');
    Route::post('/swaps', [SwapRequestController::class, 'store'])->name('swaps.store');
    Route::get('/swaps/{swap}', [SwapRequestController::class, 'show'])->name('swaps.show');
    Route::post('/swaps/{swap}/accept', [SwapRequestController::class, 'accept'])->name('swaps.accept');
    Route::post('/swaps/{swap}/reject', [SwapRequestController::class, 'reject'])->name('swaps.reject');
    Route::delete('/swaps/{swap}/cancel', [SwapRequestController::class, 'cancel'])->name('swaps.cancel');
    Route::post('/swaps/{swap}/complete', [SwapRequestController::class, 'complete'])->name('swaps.complete');
    
    // لوحة التحكم
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
