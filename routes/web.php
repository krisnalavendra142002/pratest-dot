<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('auth.login');
})->name('base');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'index'])->name('auth.login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('auth.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::prefix('product-category')->name('product-category.')->group(function () {
        Route::post('datatable', [ProductCategoryController::class, 'datatable'])->name('datatable');
    });
    Route::resource('product-category', ProductCategoryController::class)->except(['show']);

    Route::prefix('product')->name('product.')->group(function () {
        Route::post('datatable', [ProductController::class, 'datatable'])->name('datatable');
    });
    Route::resource('product', ProductController::class)->except(['show']);
});
