<?php

use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\Back\ScheduleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Resource (Otomatis menangani index, create, store, show, edit, update, destroy)
Route::resource('member', MemberController::class);
Route::resource('event', EventController::class);
Route::resource('schedule', ScheduleController::class);

// Route Authentication bawaan Laravel UI / Breeze / Fortify
Auth::routes();

// Route Dashboard / Home
Route::get('/home', [HomeController::class, 'index'])->name('home');
