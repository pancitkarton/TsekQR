<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Livewire\GateScanner;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AccountActivationController;
use App\Http\Controllers\AdminDocumentController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('/account/activate/{user}', [AccountActivationController::class, 'activate'])
    ->middleware('signed')
    ->name('account.activate');

    Route::view('/signup', 'auth.signup')
        ->name('signup');

    Route::post('/signup', [RegisteredUserController::class, 'store'])
    ->name('signup.store');
});

Route::view('/admin-dashboard', 'admin-dashboard.admin-dashboard')
    ->middleware('auth')
    ->name('admin.dashboard');

Route::get('/admin/documents/{document}/view', [AdminDocumentController::class, 'view'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.documents.view');

Route::view('/security-dashboard', 'security-dashboard.index')
    ->middleware('auth')
    ->name('security.dashboard');

Route::view('/vehicle-owner-dashboard', 'vehicle-owner.index')
    ->middleware('auth')
    ->name('vehicle-owner.dashboard');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
