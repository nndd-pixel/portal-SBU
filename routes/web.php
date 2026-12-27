<?php

use App\Http\Controllers\Admin\ArtworkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExhibitionController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');
    Route::get('/berita', 'posts')->name('posts.index');
    Route::get('/berita/{slug}', 'post')->name('posts.show');
    Route::get('/galeri', 'gallery')->name('gallery.index');
    Route::get('/galeri/{slug}', 'artwork')->name('gallery.show');
    Route::get('/pameran', 'exhibitions')->name('exhibitions.index');
    Route::get('/pameran/{slug}', 'exhibition')->name('exhibitions.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', PostController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('hero-slides', HeroSlideController::class)
            ->parameters(['hero-slides' => 'heroSlide'])
            ->except(['show']);

        Route::get('pages/sambutan', [PageController::class, 'editGreeting'])->name('pages.greeting.edit');
        Route::put('pages/sambutan', [PageController::class, 'updateGreeting'])->name('pages.greeting.update');
        Route::get('pages/visi-misi', [PageController::class, 'editVisionMission'])->name('pages.vision-mission.edit');
        Route::put('pages/visi-misi', [PageController::class, 'updateVisionMission'])->name('pages.vision-mission.update');

        Route::resource('study-programs', StudyProgramController::class)
            ->parameters(['study-programs' => 'studyProgram'])
            ->except(['show']);

        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);

        Route::resource('site-links', SiteLinkController::class)
            ->parameters(['site-links' => 'siteLink'])
            ->except(['show']);

        Route::resource('artworks', ArtworkController::class);
        Route::resource('exhibitions', ExhibitionController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
