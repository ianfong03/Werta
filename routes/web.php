<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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