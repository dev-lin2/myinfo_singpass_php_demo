<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/verification/singpass');

Route::prefix('verification/singpass')->name('myinfo.')->group(function () {
    Route::get('/',          [\App\Http\Controllers\TestController::class, 'index'])->name('index');
    Route::get('/start',     [\App\Http\Controllers\TestController::class, 'start'])->name('start');
    Route::get('/callback',  [\App\Http\Controllers\TestController::class, 'callback'])->name('callback');
    Route::get('/profile',   [\App\Http\Controllers\TestController::class, 'profile'])->name('profile');
    Route::get('/raw',       [\App\Http\Controllers\TestController::class, 'raw'])->name('raw');
    Route::get('/logout',    [\App\Http\Controllers\TestController::class, 'logout'])->name('logout');
});
