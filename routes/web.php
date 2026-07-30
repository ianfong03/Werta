<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware('profile.complete');

// Auth — guests only
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

// Google OAuth
Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Complete profile — role selection + PDPA consent for social sign-ups
Route::middleware('auth')->group(function () {
    Route::get('/complete-profile',  [ProfileController::class, 'showComplete'])->name('profile.complete');
    Route::post('/complete-profile', [ProfileController::class, 'complete'])->name('profile.complete.post');
});

// Language switch
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ms'], true)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/assessment', function () {
    return view('assessment');
});

Route::get('/assessment/questions', function () {
    return view('assessment-questions');
});

Route::get('/assessment/processing', function () {
    return view('assessment-processing');
});

Route::get('/assessment/email', function () {
    return view('assessment-email');
});

Route::get('/assessment/results', function () {
    return view('assessment-results');
});