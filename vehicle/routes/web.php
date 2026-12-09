<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Livewire\GateScanner;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::redirect('/', '/dashboard');

Route::view('/admin-dashboard', 'admin-dashboard.admin-dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::view('/signup', 'auth.signup')
        ->name('signup');

    Route::post('/signup', [RegisteredUserController::class, 'store'])
    ->name('signup.store');
});

Route::view(
    '/security-dashboard', 
    'security-dashboard.index'
    )->name('security.dashboard');

Route::view(
    '/vehicle-owner-dashboard',
    'vehicle-owner.index'
)->name('vehicle-owner.dashboard');

Route::view('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
