<?php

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
