<?php

use App\Http\Controllers\Auth\GitHubController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('auth')->group(function () {
    Route::middleware('auth')->post('logout', [HomeController::class, 'logout'])->name('logout');

    Route::middleware('guest')->group(function() {
        Route::get('login', [HomeController::class, 'login'])->name('login');

        Route::get('google/redirect', [GoogleController::class, 'redirect'])->name('google-redirect');
        Route::get('google/callback', [GoogleController::class, 'callback'])->name('google-callback');

        Route::get('github/redirect', [GitHubController::class, 'redirect'])->name('github-redirect');
        Route::get('github/callback', [GitHubController::class, 'callback'])->name('github-callback');
    });
});
