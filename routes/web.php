<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\GuideController;
use App\Http\Controllers\Web\ActivityLogController;
use App\Http\Controllers\Web\UserController;

use App\Http\Controllers\Web\LandingController;

// Public Guest Portal & Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/read/articles/{slug}', [LandingController::class, 'showArticle'])->name('public.articles.show');
Route::get('/read/guides/{id}', [LandingController::class, 'showGuide'])->name('public.guides.show');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kategori Artikel
    Route::resource('categories', CategoryController::class)->middleware('role:admin');

    // Artikel
    Route::resource('articles', ArticleController::class);
    Route::patch('articles/{article}/approve', [ArticleController::class, 'approve'])
        ->name('articles.approve')
        ->middleware('role:admin');
    Route::patch('articles/{article}/reject', [ArticleController::class, 'reject'])
        ->name('articles.reject')
        ->middleware('role:admin');

    // Panduan Ibadah (Guides)
    Route::resource('guides', GuideController::class);
    Route::patch('guides/{guide}/toggle-featured', [GuideController::class, 'toggleFeatured'])
        ->name('guides.toggle-featured')
        ->middleware('role:admin');

    // Audit Log Keamanan
    Route::get('activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index')
        ->middleware('role:admin');

    // Manajemen Pengguna
    Route::resource('users', UserController::class)->middleware('role:admin');
});
