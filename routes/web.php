<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    foreach (['login', 'register'] as $path) {
        Route::view("/$path", 'auth', ['new' => $path === 'register'])->name($path);
        Route::post("/$path", [AccountController::class, 'enter'])->middleware('throttle:8,1')->name($path == 'login' ? 'signin' : 'signup');
    }
});
Route::middleware('auth')->group(function () {
    foreach (['dashboard', 'calendar', 'matrix', 'timer', 'analytics', 'courses', 'settings'] as $page) {
        Route::get($page == 'dashboard' ? '/' : "/$page", [WorkspaceController::class, 'show'])->name($page);
    }
    foreach (['tasks', 'courses'] as $type) {
        Route::post("/$type/{id?}", [AcademicController::class, 'save'])->whereNumber('id')->name("$type.save");
        Route::delete("/$type/{id}", [AcademicController::class, 'delete'])->whereNumber('id')->name("$type.delete");
    }
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::post('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::post('/focus', [WorkspaceController::class, 'timer'])->name('focus');
    Route::match(['get', 'post'], '/alerts', [WorkspaceController::class, 'alerts'])->name('alerts');
});
