<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EspInformationController;




Route::get('/esp-information', [EspInformationController::class, 'index']);