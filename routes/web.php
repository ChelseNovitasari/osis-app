<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\Back\ScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Depan Publik (Landing Page)
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/event/{id}', [FrontController::class, 'showEvent'])->name('front.event.show');
// Dokumentasi kegiatan
Route::get('/kegiatan', [FrontController::class, 'eventsDok'])->name('front.event.index');

Route::get('/sekbid', function () {
    return view('sekbid.index');
})->name('sekbid.index');

// Authentication Routes
Auth::routes();

// Route Admin / Dashboard (Backend)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Resource Routes
    Route::resource('member', MemberController::class);
    Route::resource('event', EventController::class);
    Route::resource('schedule', ScheduleController::class);
});
