<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ScheduleController;

Route::get('/', [DashboardController::class, 'index'])->name('home');

// Dashboard routes - menggunakan Route::resource + tambahan custom routes
Route::resource('artists', ArtistController::class)->only(['index', 'show']);
// Placeholder routes untuk menu lainnya
Route::resource('/schedule', ScheduleController::class)->only(['index']);

Route::get('/event', function () {
    return view('event.index');
})->name('event.index');

Route::get('/shop', function () {
    return view('shop.index');
})->name('shop.index');

Route::get('/achievement', function () {
    return view('achievement.index');
})->name('achievement.index');
