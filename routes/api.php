<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\SlotController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('venue', [VenueController::class, 'index']);
Route::get('/display', [VenueController::class, 'display']);
Route::get('/display/{id}', [VenueController::class, 'detailDisplay']);

Route::post('/slots', [SlotController::class, 'getSlots']);