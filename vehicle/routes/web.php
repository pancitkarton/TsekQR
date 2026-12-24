<?php

use App\Enums\UserRole;
use App\Http\Controllers\AdminDocumentController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\Auth\AccountActivationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\TemporaryVisitorController;
use App\Http\Controllers\VehicleOwnerVehicleController;
use App\Http\Controllers\VehicleQrCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::get('/dashboard', function () {
    abort_unless(auth()->check(), 401);

    $dashboardRoute = match (auth()->user()->role) {
        UserRole::Administrator => 'admin.dashboard',
        UserRole::SecurityOfficer => 'security.dashboard',
        UserRole::RegisteredUser => 'vehicle-owner.dashboard',
    };

    return redirect()->route($dashboardRoute);
})->middleware('auth')->name('dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::view('/signup', 'auth.signup')->name('signup');
    Route::post('/signup', [RegisteredUserController::class, 'store'])->name('signup.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

Route::get('/account/activate/{user}', [AccountActivationController::class, 'activate'])
    ->middleware('signed')
    ->name('account.activate');

Route::view('/admin-dashboard', 'admin-dashboard.admin-dashboard')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

Route::get('/admin/archive-restore', fn () => redirect()->route('admin.dashboard', ['tab' => 'restore']))
    ->middleware(['auth', 'role:admin'])
    ->name('admin.archive-restore');

Route::post('/admin/profile', [AdminProfileController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.profile.update');

Route::get('/admin/documents/{document}/view', [AdminDocumentController::class, 'view'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.documents.view');
Route::get('/renewal-documents/{document}/view', [AdminDocumentController::class, 'viewRenewal'])
    ->middleware('auth')
    ->name('renewal.documents.view');

Route::get('/security/documents/{document}/view', [AdminDocumentController::class, 'view'])
    ->middleware(['auth', 'role:security'])
    ->name('security.documents.view');

Route::get('/vehicle-owner/documents/{document}/view', [AdminDocumentController::class, 'view'])
    ->middleware(['auth', 'role:user'])
    ->name('vehicle-owner.documents.view');

Route::get('/security/temporary-visitors/{temporaryVisitor}/qr', [TemporaryVisitorController::class, 'qr'])
    ->middleware(['auth', 'role:security'])
    ->name('temporary-visitor.qr');

Route::get('/security/temporary-visitors/{temporaryVisitor}/receipt', [TemporaryVisitorController::class, 'receipt'])
    ->middleware(['auth', 'role:security'])
    ->name('temporary-visitor.receipt');

Route::view('/security-dashboard', 'security-dashboard.index')
    ->middleware('auth')
    ->name('security.dashboard');

Route::view('/vehicle-owner-dashboard', 'vehicle-owner.index')
    ->middleware('auth')
    ->name('vehicle-owner.dashboard');

Route::post('/vehicle-owner/vehicles', [VehicleOwnerVehicleController::class, 'store'])
    ->middleware(['auth', 'role:user'])
    ->name('vehicle-owner.vehicles.store');

Route::post('/vehicle-owner/vehicles/{vehicle}/renew', [VehicleOwnerVehicleController::class, 'renew'])
    ->middleware(['auth', 'role:user'])
    ->name('vehicle-owner.vehicles.renew');

Route::get('/vehicle/{vehicle}/qr-code', [VehicleQrCodeController::class, 'show'])
    ->middleware('auth')
    ->name('vehicle-owner.qr-code');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
