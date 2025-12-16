<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'loginGet'])->name('login.get');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/super-admin-dashboard', [AuthController::class, 'superAdminDashboard'])->name('super-admin-dashboard');
});

// Redirect root URL to login
Route::redirect('/', '/login');