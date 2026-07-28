<?php

use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
