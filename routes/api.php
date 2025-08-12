<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\TiketController;
use App\Http\Controllers\API\OrderController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Resource untuk Event, Tiket, Order
    Route::apiResource('events', EventController::class);
    Route::apiResource('tikets', TiketController::class);
    Route::apiResource('orders', OrderController::class);
});
