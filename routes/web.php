<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;

Route::get('/', function () {
    return view('welcome');
});

// Login Google
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Logout - Pastikan ada ->name('logout')
Route::get('logout', [GoogleController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', function () {
    return "
        <h1>Selamat Datang, " . auth()->user()->name . "!</h1>
        <p>Kamu berhasil login pakai Google.</p>
        <br>
        <a href='" . route('logout') . "' style='color: red; font-weight: bold;'>[ Keluar / Logout ]</a>
    ";
})->middleware(['auth']);