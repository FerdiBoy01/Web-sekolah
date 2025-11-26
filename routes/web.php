<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AcademicController;


// Route Frontend (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-sekolah', [HomeController::class, 'about'])->name('about');
Route::get('/guru-staf', [HomeController::class, 'teachers'])->name('teachers');
Route::get('/berita', [HomeController::class, 'posts'])->name('posts');
Route::get('/berita/{slug}', [HomeController::class, 'postDetail'])->name('posts.show');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/organisasi', [HomeController::class, 'organizations'])->name('organizations');

// ROUTE BARU: PRESTASI
Route::get('/prestasi', [HomeController::class, 'achievements'])->name('achievements');

// Route Akademik
Route::prefix('akademik')->name('academic.')->group(function () {
    Route::get('/struktur-organisasi', [AcademicController::class, 'structure'])->name('structure');
    Route::get('/kurikulum', [AcademicController::class, 'curriculum'])->name('curriculum');
    Route::get('/fasilitas', [AcademicController::class, 'facilities'])->name('facilities');
});

// Route Auth
Auth::routes(['register' => false]);

// Route Admin
Route::prefix('admin')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
    Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class)->only(['index', 'store', 'destroy']);
    Route::resource('facilities', \App\Http\Controllers\Admin\FacilityController::class);
    Route::resource('achievements', \App\Http\Controllers\Admin\AchievementController::class);
    Route::resource('organizations', \App\Http\Controllers\Admin\OrganizationController::class);

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('/academic-settings', [\App\Http\Controllers\Admin\SettingController::class, 'academic'])->name('academic.settings');
});
