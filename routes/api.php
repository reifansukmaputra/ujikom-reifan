<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\NewsApiController;

// Gallery API Routes
Route::prefix('gallery')->group(function () {
    Route::get('/', [GalleryApiController::class, 'index']);
    Route::get('/stats', [GalleryApiController::class, 'stats']);
    Route::get('/categories', [GalleryApiController::class, 'categories']);
    Route::get('/{gallery}', [GalleryApiController::class, 'show']);
});

// News API Routes
Route::prefix('news')->group(function () {
    Route::get('/', [NewsApiController::class, 'index']);
    Route::get('/stats', [NewsApiController::class, 'stats']);
    Route::get('/categories', [NewsApiController::class, 'categories']);
    Route::get('/latest', [NewsApiController::class, 'latest']);
    Route::get('/{news}', [NewsApiController::class, 'show']);
    Route::get('/slug/{slug}', [NewsApiController::class, 'showBySlug']);
});
