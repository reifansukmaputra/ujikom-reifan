<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\GalleryInteractionController;

Route::get('/', [PublicController::class, 'home'])->name('home');

// Public pages
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/galeri/{gallery}', [PublicController::class, 'showGallery'])->name('gallery.show');

// Gallery interactions (public)
Route::post('/galeri/{gallery}/like', [GalleryInteractionController::class, 'toggleLike'])->name('gallery.like');
Route::get('/galeri/{gallery}/comments', [GalleryInteractionController::class, 'getComments'])->name('gallery.comments');
Route::post('/galeri/{gallery}/comments', [GalleryInteractionController::class, 'addComment'])->middleware(['auth'])->name('gallery.comments.store');

Route::get('/berita', [PublicController::class, 'news'])->name('news');
Route::get('/berita/{news}', [PublicController::class, 'showNews'])->name('news.show');

Route::get('/tentang', [PublicController::class, 'about'])->name('about');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin routes
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Resource routes for admin content
    Route::resource('gallery', GalleryController::class)->parameters(['gallery' => 'gallery']);
    Route::resource('news', NewsController::class)->parameters(['news' => 'news']);
    Route::resource('users', UserController::class)->parameters(['users' => 'user']);
    // Analytics - Likes and Comments management
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::post('/comments/{comment}/approve', [AdminController::class, 'approveComment'])->name('comments.approve');
    Route::delete('/comments/{comment}', [AdminController::class, 'deleteComment'])->name('comments.delete');
    Route::delete('/likes/{like}', [AdminController::class, 'deleteLike'])->name('likes.delete');
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/system', [SettingsController::class, 'updateSystem'])->name('settings.system');
    Route::post('/settings/delete-account', [SettingsController::class, 'deleteAccount'])->name('settings.delete');
    Route::get('/settings/export', [SettingsController::class, 'exportData'])->name('settings.export');
    Route::get('/settings/system-info', [SettingsController::class, 'systemInfo'])->name('settings.systemInfo');
    Route::post('/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clearCache');
});
