<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// MyInfo demo routes
Route::prefix('myinfo')->name('myinfo.')->group(function () {
    Route::get('/', [\App\Http\Controllers\MyInfoController::class, 'index'])->name('index');
    Route::post('/start', [\App\Http\Controllers\MyInfoController::class, 'start'])->name('start');
    Route::get('/callback', [\App\Http\Controllers\MyInfoController::class, 'callback'])->name('callback');
    Route::get('/profile', [\App\Http\Controllers\MyInfoController::class, 'profile'])->name('profile');
    Route::get('/raw', [\App\Http\Controllers\MyInfoController::class, 'raw'])->name('raw');
    Route::post('/logout', [\App\Http\Controllers\MyInfoController::class, 'logout'])->name('logout');
});
