<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Supports both /api/... (as specified in project brief) and /api/v1/...
*/

$registerApiRoutes = function () {
    // Authentication
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    // Public tracking (no auth required)
    Route::get('/track/{trackingNumber}', function (string $trackingNumber) {
        $shipment = \App\Models\Shipment::where('tracking_number', $trackingNumber)
            ->with(['carrier:id,name,code', 'originLocation:id,name,city,country', 'destinationLocation:id,name,city,country', 'currentLocation:id,name,city,country'])
            ->first();

        if (!$shipment) {
            return response()->json(['message' => 'Shipment not found.'], 404);
        }

        $events = $shipment->trackingEvents()
            ->with('location:id,name,city,country,latitude,longitude')
            ->orderBy('occurred_at', 'desc')
            ->get();

        return response()->json([
            'shipment' => [
                'tracking_number'   => $shipment->tracking_number,
                'status'            => $shipment->status,
                'carrier'           => $shipment->carrier->name,
                'origin'            => $shipment->originLocation->full_name ?? null,
                'destination'       => $shipment->destinationLocation->full_name ?? null,
                'current_location'  => $shipment->currentLocation->full_name ?? null,
                'estimated_arrival' => $shipment->estimated_arrival?->toDateTimeString(),
                'eta_delay_days'    => $shipment->eta_delay_days,
                'progress'          => $shipment->progress_percentage,
            ],
            'timeline' => $events,
        ]);
    });

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user',   [AuthController::class, 'user']);

        // Shipments
        Route::get('/shipments',                      [ShipmentController::class, 'index']);
        Route::post('/shipments',                     [ShipmentController::class, 'store']);
        Route::get('/shipments/dashboard',            [ShipmentController::class, 'dashboard']);
        Route::get('/shipments/{shipment}',           [ShipmentController::class, 'show']);
        Route::put('/shipments/{shipment}',           [ShipmentController::class, 'update']);
        Route::patch('/shipments/{shipment}',         [ShipmentController::class, 'update']);
        Route::delete('/shipments/{shipment}',        [ShipmentController::class, 'destroy']);
        Route::patch('/shipments/{shipment}/status',  [ShipmentController::class, 'updateStatus']);
        Route::get('/shipments/{shipment}/tracking',  [ShipmentController::class, 'tracking']);
        Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'addTrackingEvent']);

        // Exceptions
        Route::get('/shipments/{shipment}/exceptions',  [ExceptionController::class, 'index']);
        Route::post('/shipments/{shipment}/exceptions', [ExceptionController::class, 'store']);
        Route::patch('/exceptions/{exception}',         [ExceptionController::class, 'update']);
        Route::get('/exceptions',                       [ExceptionController::class, 'allOpen']);

        // Carriers
        Route::get('/carriers',              [CarrierController::class, 'index']);
        Route::post('/carriers',             [CarrierController::class, 'store']);
        Route::get('/carriers/{carrier}',    [CarrierController::class, 'show']);
        Route::put('/carriers/{carrier}',    [CarrierController::class, 'update']);
        Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy']);

        // Locations
        Route::get('/locations',            [LocationController::class, 'index']);
        Route::post('/locations',           [LocationController::class, 'store']);
        Route::get('/locations/{location}', [LocationController::class, 'show']);
        Route::put('/locations/{location}', [LocationController::class, 'update']);
        Route::post('/locations/geocode',   [LocationController::class, 'geocode']);

        // Notifications
        Route::get('/notifications',                  [NotificationController::class, 'index']);
        Route::patch('/notifications/{notification}', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all',        [NotificationController::class, 'markAllRead']);
    });
};

Route::group([], $registerApiRoutes);
Route::prefix('v1')->group($registerApiRoutes);

// Fallback
Route::fallback(function () {
    return response()->json([
        'message' => 'API endpoint not found.',
    ], 404);
});
