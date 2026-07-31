<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\Back\ScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. Halaman Depan Publik (Landing Page)
Route::get('/', [FrontController::class, 'index'])->name('front.index');

// 2. Route Admin / Dashboard (Backend)
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('member', MemberController::class);
Route::resource('event', EventController::class);
Route::resource('schedule', ScheduleController::class);
