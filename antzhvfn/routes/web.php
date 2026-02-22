<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\WritingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [PageController::class, 'about'])->name('about');
Route::get('/writings', [WritingController::class, 'index'])->name('writings');
Route::get('/writings/{id}', [WritingController::class, 'show'])->name('writings.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/playground', [PageController::class, 'playground'])->name('playground');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Admin Login
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Routes
Route::prefix('/admin')->middleware('auth.admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Writings Management
    Route::get('/writings', [AdminController::class, 'writings'])->name('admin.writings');
    Route::get('/writings/create', [AdminController::class, 'createWriting'])->name('admin.writings.create');
    Route::post('/writings', [AdminController::class, 'storeWriting'])->name('admin.writings.store');
    Route::get('/writings/{id}/edit', [AdminController::class, 'editWriting'])->name('admin.writings.edit');
    Route::post('/writings/{id}', [AdminController::class, 'updateWriting'])->name('admin.writings.update');
    Route::post('/writings/{id}/delete', [AdminController::class, 'deleteWriting'])->name('admin.writings.delete');
    
    // Gallery Management
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('admin.gallery');
    Route::post('/gallery/upload', [AdminController::class, 'uploadGallery'])->name('admin.gallery.upload');
    Route::post('/gallery/{id}/delete', [AdminController::class, 'deleteGallery'])->name('admin.gallery.delete');
});
