<?php

use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// route member
Route::resource('member', MemberController::class);
Route::get('/member/{id}/edit', [MemberController::class, 'edit']);
Route::delete('/member/{id}', [MemberController::class, 'destroy']);

// route event
Route::resource('event', EventController::class);
Route::get('/event/{id}/edit', [EventController::class, 'edit']);
Route::delete('/event/{id}', [EventController::class, 'destroy']);

// route schedule
Route::resource('schedule', ScheduleController::class);
Route::get('/schedule/{id}/edit', [ScheduleController::class, 'edit']);
Route::delete('/schedule/{id}', [ScheduleController::class, 'destroy']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
