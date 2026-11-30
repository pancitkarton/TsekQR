<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello po! Testing lang';
});

Route::view('/admin-dashboard', 'admin-dashboard.admin-dashboard');
