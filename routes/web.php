<?php

use App\Http\Controllers\Front\Auth\AuthController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Front\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [EventController::class, 'index'])->name('events.index');
    Route::resource('events', EventController::class)->except(['index', 'edit', 'update']);

    Route::post('events/{event}/join', [EventController::class, 'join'])->name('events.join');
    Route::post('events/{event}/leave', [EventController::class, 'leave'])->name('events.leave');

    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
});
