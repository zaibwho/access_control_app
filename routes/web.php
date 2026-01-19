<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\RfidInformationController;

// Web auth + load balance routes
Route::get('/login', [RfidInformationController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [RfidInformationController::class, 'login'])->name('login');
Route::post('/logout', [RfidInformationController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/load', [RfidInformationController::class, 'showLoadForm'])->name('load.form');
    Route::post('/load', [RfidInformationController::class, 'processLoad'])->name('load.process');
});
