<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobileAppController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute yang butuh login
Route::middleware(['auth'])->group(function () {
    Route::resource('mobile-apps', MobileAppController::class);
    Route::get('/dashboard', function() { return redirect('/mobile-apps'); });
});