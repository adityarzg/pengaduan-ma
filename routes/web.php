<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

Route::get('/syarat', function () {
    return view('syarat');
});

Route::get('/faq', [App\Http\Controllers\FaqController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/tickets/create', [App\Http\Controllers\TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [App\Http\Controllers\TicketController::class, 'store'])->name('tickets.store');
});

// External Auth Routes
Route::get('/login/external', function () {
    return view('auth.login-external');
})->name('login.external');

Route::post('/login/external', [App\Http\Controllers\Auth\ExternalAuthController::class, 'login'])->name('login.external.submit');
Route::post('/register/external', [App\Http\Controllers\Auth\ExternalAuthController::class, 'register'])->name('register.external.submit');
Route::post('/logout', [App\Http\Controllers\Auth\ExternalAuthController::class, 'logout'])->name('logout');

Route::get('/auth/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

Route::get('/login', function () {
    return redirect()->route('login.external');
})->name('login');
