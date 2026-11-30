<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiCarrierController;
use App\Http\Controllers\Api\ApiExceptionController;
use App\Http\Controllers\Api\ApiLocationController;
use App\Http\Controllers\Api\ApiShipmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes - JekCargo Global Shipment Visibility
|--------------------------------------------------------------------------
*/

// Public Authentication Endpoints
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

// Protected API Endpoints (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);

    // Shipments
    Route::get('/shipments', [ApiShipmentController::class, 'index']);
    Route::post('/shipments', [ApiShipmentController::class, 'store']);
    Route::get('/shipments/{id}', [ApiShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{id}', [ApiShipmentController::class, 'update']);
    Route::delete('/shipments/{id}', [ApiShipmentController::class, 'destroy']);

    // Tracking Events for Shipment
    Route::get('/shipments/{id}/tracking', [ApiShipmentController::class, 'tracking']);
    Route::post('/shipments/{id}/tracking', [ApiShipmentController::class, 'storeTracking']);

    // Exceptions for Shipment
    Route::get('/shipments/{id}/exceptions', [ApiShipmentController::class, 'exceptions']);
    Route::post('/shipments/{id}/exceptions', [ApiShipmentController::class, 'storeException']);

    // Exception Management
    Route::patch('/exceptions/{id}', [ApiExceptionController::class, 'update']);

    // Carriers
    Route::get('/carriers', [ApiCarrierController::class, 'index']);
    Route::post('/carriers', [ApiCarrierController::class, 'store']);

    // Locations
    Route::get('/locations', [ApiLocationController::class, 'index']);
    Route::post('/locations', [ApiLocationController::class, 'store']);
});
