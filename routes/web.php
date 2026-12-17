<?php

use App\Http\Controllers\Backend\AlbumController;
use App\Http\Controllers\Backend\ArtistController;
use App\Http\Controllers\Backend\Auth\LoginController;
use App\Http\Controllers\Backend\LyricController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('lyrics.index');
});


Route::prefix('dashboard')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('dashboard.login');
    Route::post('/login', [LoginController::class, 'login'])->name('dashboard.login.post');

    Route::post('/logout', [LoginController::class, 'logout'])->name('dashboard.logout');

});

// Route::view('/dashboard/login', 'auth.login')->name('login');

Route::resource('lyrics', LyricController::class);
Route::resource('artists', ArtistController::class);
Route::resource('albums', AlbumController::class);