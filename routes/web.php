<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\LyricController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('lyrics.index');
});

Route::resource('lyrics', LyricController::class);
Route::resource('artists', ArtistController::class);
Route::resource('albums', AlbumController::class);

