<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserConsentController;
use App\Http\Middleware\SecureAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/privacy', function () { return view('privacy'); })->name('privacy');
Route::get('/terms', function () { return view('terms'); })->name('terms');

Route::post('/consent', [UserConsentController::class, 'record'])->name('consent');
Route::get('/consent', [UserConsentController::class, 'check'])->name('check-consent');

Route::group(['prefix' => 'admin'], function () {
    // unauthorized error page
    Route::get('/ip-blocked', function() { return view('admin.ip-blocked'); })->name('admin.ip.blocked');

    // secured admin route
    Route::group(['middleware' => SecureAdminMiddleware::class], function () {
        Route::get('/login', function () { return view('layouts.login'); })->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('admin.login');
        
        // authenticated admin route
        Route::group(['middleware' => 'auth'], function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
            Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        });
    });
});