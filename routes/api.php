<?php

use App\Http\Controllers\RfidInformationController;
use App\Http\Controllers\EspInformationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Place specific routes before parameterized routes to avoid accidental capture
Route::post('/rfid/deduct-amount', [RfidInformationController::class, 'deductAmount']);

Route::post('/rfid/{tag_info}', [RfidInformationController::class, 'getTagByInfo']);

Route::resource('rfid-information', RfidInformationController::class);
Route::get('/esp-information', [EspInformationController::class, 'index']);