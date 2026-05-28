<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\AuthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('venue', [VenueController::class, 'index']);
    Route::get('/display', [VenueController::class, 'display']);
    Route::get('/display/{id}', [VenueController::class, 'detailDisplay']);


    Route::post('/slots', [SlotController::class, 'getSlots']);
    Route::get('/slot/find', [SlotController::class, 'find']);



    Route::post('/midtrans/webhook', [MidtransController::class, 'webhook']);

    Route::get('/bookingCode', [BookingController::class, 'getCode']);
    Route::post('/booking/store', [BookingController::class, 'store']);
    Route::get('/booking/my',              [BookingController::class, 'myBookings']);
    Route::get('/booking/{code}',          [BookingController::class, 'show']);
    Route::patch('/booking/{code}/cancel', [BookingController::class, 'cancel']);


    Route::get('/court/{id}/venue', [CourtController::class, 'getVenueByCourt']);

    Route::post('/logout', [AuthController::class, 'logout']);
    
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
