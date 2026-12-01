<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Livewire\GateScanner;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello po! Testing lang';
});

Route::view('/admin-dashboard', 'admin-dashboard.admin-dashboard');
Route::view('/login', 'auth.login')->name('login');
Route::view('/signup', 'auth.signup')->name('signup');
