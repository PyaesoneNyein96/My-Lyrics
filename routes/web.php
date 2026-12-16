<?php

use App\Http\Controllers\LyricController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('lyrics.index');
});

Route::resource('lyrics', LyricController::class);

