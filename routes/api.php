<?php

use App\Http\Controllers\RfidInformationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/rfid/{tag_info}', [RfidInformationController::class, 'getTagByInfo']);

Route::resource('rfid-information', RfidInformationController::class);
