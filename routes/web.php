<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('action.login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', [MahasiswaController::class, 'index']);

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/about', function () {
    return view('page.about');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.home');
    })->name('home');

    // Tambahan: Export PDF
    Route::get('projects/pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('projects.pdf');
    Route::get('projects/{id}/pdf', [AdminProjectController::class, 'exportPdfById'])
        ->name('projects.pdfSingle');

    Route::resource('projects', AdminProjectController::class)->except(['show']);

    // Halaman CRUD Data Users dengan AJAX & REST API
    Route::get('/users', [UserController::class, 'page'])->name('users.index');
});
