
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingEventController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentExceptionController;
use App\Http\Controllers\Api\NotificationController;

// ==========================================
// 1. AUTHENTICATION API
// ==========================================

// Login API dengan batas 5 percobaan per menit
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

// ==========================================
// 2. PROTECTED API - SANCTUM
// ==========================================

Route::middleware(['auth:sanctum', 'api.active'])->group(function () {

    // --------------------------------------
    // AUTHENTICATION - ALL ROLES
    // --------------------------------------

    Route::middleware('role:admin,logistics_operator,customer')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);

        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // --------------------------------------
        // SHIPMENT API
        // --------------------------------------

        Route::get('/shipments', [ShipmentController::class, 'index']);
        Route::get('/shipments/{id}', [ShipmentController::class, 'show']);

        // --------------------------------------
        // TRACKING EVENT API
        // --------------------------------------

        Route::get('/tracking-events', [TrackingEventController::class, 'index']);

        Route::get(
            '/tracking-events/shipments/{shipmentId}',
            [TrackingEventController::class, 'byShipment']
        );

        // --------------------------------------
        // CARRIER API
        // --------------------------------------

        Route::get('/carriers', [CarrierController::class, 'index']);
        Route::get('/carriers/{id}', [CarrierController::class, 'show']);

        // --------------------------------------
        // LOCATION API
        // --------------------------------------

        Route::get('/locations', [LocationController::class, 'index']);
        Route::get('/locations/{id}', [LocationController::class, 'show']);

        // --------------------------------------
        // SHIPMENT EXCEPTION API
        // --------------------------------------

        Route::get('/exceptions', [ShipmentExceptionController::class, 'index']);
        Route::get('/exceptions/{id}', [ShipmentExceptionController::class, 'show']);

        // --------------------------------------
        // NOTIFICATION API
        // --------------------------------------

        Route::get('/notifications', [NotificationController::class, 'index']);

        Route::patch(
            '/notifications/{id}/read',
            [NotificationController::class, 'markAsRead']
        );

    });

});
