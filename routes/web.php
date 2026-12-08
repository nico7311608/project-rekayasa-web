<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// ===== Halaman publik (company profile) =====
Route::get('/', [PublicController::class, 'home'])->name('home');

// ===== Autentikasi manual =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Halaman admin (dilindungi middleware) =====
Route::prefix('admin')->name('admin.')->middleware('auth.admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CompanyProfileController::class, 'update'])->name('profile.update');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show');

    Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');
    Route::get('/reports/products/pdf', [ReportController::class, 'productsPdf'])->name('reports.products.pdf');
});

// ===== SEMENTARA: hapus setelah dipakai sekali =====
Route::get('/setup-data/nico-frozen-7391', function () {
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    return 'Seeder selesai.';
});