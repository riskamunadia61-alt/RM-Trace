
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerShipmentController;
use App\Http\Controllers\OperatorDashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentRouteController;
use App\Http\Controllers\ShipmentItemController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ShipmentMapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// DASHBOARD UMUM SETELAH LOGIN
// ==========================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ==========================================
// PROFILE DAN NOTIFICATION CENTER
// ==========================================

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Notification Center
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [
        NotificationController::class,
        'markAsRead'
    ])->name('notifications.read');

    Route::patch('/notifications/read-all', [
        NotificationController::class,
        'markAllAsRead'
    ])->name('notifications.read-all');
});

// ==========================================
// ADMINISTRATOR
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Administrator
        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        // USER MANAGEMENT
        Route::resource('users', UserController::class);
    });

// ==========================================
// LOGISTICS OPERATOR
// ==========================================

Route::middleware(['auth', 'role:logistics_operator'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {

        // Dashboard Logistics Operator
        Route::get('/dashboard', [
            OperatorDashboardController::class,
            'index'
        ])->name('dashboard');
    });

// ==========================================
// CUSTOMER
// ==========================================

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard Customer
        Route::get('/dashboard', [
            CustomerDashboardController::class,
            'index'
        ])->name('dashboard');

        // Detail tracking khusus shipment milik customer
        Route::get('/shipments/{shipment}', [
            CustomerShipmentController::class,
            'show'
        ])->name('shipments.show');
    });

// ==========================================
// SHIPMENT, TRACKING, MAP, CARRIER,
// LOCATION, EXCEPTIONS, REPORTS,
// DAN AUDIT LOGS
// Hanya Administrator dan Logistics Operator
// ==========================================

Route::middleware(['auth', 'role:admin,logistics_operator'])
    ->group(function () {

        // ======================================
        // AUDIT LOG MANAGEMENT
        // ======================================

        Route::get('/audit-logs', [
            AuditLogController::class,
            'index'
        ])->name('audit-logs.index');

        Route::get('/audit-logs/{auditLog}', [
            AuditLogController::class,
            'show'
        ])->name('audit-logs.show');

        // ======================================
        // REPORTS & ANALYTICS
        // ======================================

        Route::get('/reports', [
            ReportController::class,
            'index'
        ])->name('reports.index');

        // ======================================
        // TRACKING MANAGEMENT
        // ======================================

        Route::get('/tracking', [
            TrackingController::class,
            'index'
        ])->name('tracking.index');

        // ======================================
        // SHIPMENT MAP
        // ======================================

        Route::get('/shipment-map', [
            ShipmentMapController::class,
            'index'
        ])->name('shipment-map.index');

        // ======================================
        // SHIPMENT MANAGEMENT
        // ======================================

        Route::resource('shipments', ShipmentController::class);

        // Update Jadwal Segmen Perjalanan
        Route::put('/shipments/{shipmentId}/routes/{routeId}', [
            ShipmentRouteController::class,
            'updateSchedule'
        ])->name('shipments.routes.schedule.update');

        // Update status shipment
        Route::post('/shipments/{id}/status', [
            ShipmentController::class,
            'updateStatus'
        ])->name('shipments.status.update');

        // ======================================
        // SHIPMENT ITEMS
        // ======================================

        Route::post('/shipments/{shipmentId}/items', [
            ShipmentItemController::class,
            'store'
        ])->name('shipments.items.store');

        Route::put('/shipments/{shipmentId}/items/{itemId}', [
            ShipmentItemController::class,
            'update'
        ])->name('shipments.items.update');

        Route::delete('/shipments/{shipmentId}/items/{itemId}', [
            ShipmentItemController::class,
            'destroy'
        ])->name('shipments.items.destroy');

        // ======================================
        // SHIPMENT EXCEPTIONS MANAGEMENT
        // ======================================

        Route::get('/shipment-exceptions', [
            ShipmentExceptionController::class,
            'index'
        ])->name('shipment-exceptions.index');

        Route::post('/shipment-exceptions', [
            ShipmentExceptionController::class,
            'storeFromIndex'
        ])->name('shipment-exceptions.store');

        Route::post('/shipments/{shipmentId}/exceptions', [
            ShipmentExceptionController::class,
            'store'
        ])->name('shipments.exceptions.store');

        Route::put('/shipments/{shipmentId}/exceptions/{exceptionId}', [
            ShipmentExceptionController::class,
            'update'
        ])->name('shipments.exceptions.update');

        Route::delete('/shipments/{shipmentId}/exceptions/{exceptionId}', [
            ShipmentExceptionController::class,
            'destroy'
        ])->name('shipments.exceptions.destroy');

        // ======================================
        // CARRIER MANAGEMENT
        // ======================================

        Route::get('/carriers', [
            CarrierController::class,
            'index'
        ])->name('carriers.index');

        // ======================================
        // LOCATION MANAGEMENT
        // ======================================

        // Geoapify Geocoding API
        Route::post('/locations/geocode', [
            LocationController::class,
            'geocode'
        ])
            ->middleware('throttle:20,1')
            ->name('locations.geocode');

        // CRUD Locations
        Route::resource('locations', LocationController::class);
    });

// ==========================================
// ROUTE AUTENTIKASI BREEZE
// ==========================================

require __DIR__.'/auth.php';
