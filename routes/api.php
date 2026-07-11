<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\GuideApiController;

// Public API Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public Fetch API Routes (POST method)
Route::post('/articles', [ArticleApiController::class, 'getArticles']);
Route::post('/articles/detail', [ArticleApiController::class, 'getDetail']);
Route::post('/categories', [ArticleApiController::class, 'getCategories']);

// Guides API Routes (POST method)
Route::post('/guides', [GuideApiController::class, 'getGuides']);
Route::post('/guides/detail', [GuideApiController::class, 'getDetail']);

// Media Upload API Route (POST method)
Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
Route::post('/media/generate-ai', [MediaController::class, 'generateAi'])->name('media.generate-ai');

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
