<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentWebController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CarrierWebController;
use App\Http\Controllers\Admin\LocationWebController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\ExceptionWebController;
use App\Http\Controllers\NotificationWebController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', function () {
    try {
        $stats = [
            'shipmentsCount' => \App\Models\Shipment::count(),
            'countriesCount' => \App\Models\Location::distinct('country_code')->count('country_code'),
            'carriersCount'  => \App\Models\Carrier::where('is_active', true)->count(),
            'customersCount' => \App\Models\User::where('role', 'customer')->count(),
        ];
    } catch (\Throwable $e) {
        $stats = [
            'shipmentsCount' => 0,
            'countriesCount' => 0,
            'carriersCount'  => 0,
            'customersCount' => 0,
        ];
    }

    return view('landing', $stats);
})->name('home');

// Public tracking
Route::get('/track', [TrackingController::class, 'publicSearch'])->name('track');
Route::get('/track/{tracking_number}', [TrackingController::class, 'publicShow'])->name('track.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments
    Route::resource('shipments', ShipmentWebController::class);
    Route::patch('/shipments/{shipment}/status', [ShipmentWebController::class, 'updateStatus'])->name('shipments.status');
    Route::get('/shipments/{shipment}/map', [ShipmentWebController::class, 'map'])->name('shipments.map');

    // Tracking events
    Route::get('/shipments/{shipment}/events/create', [TrackingController::class, 'create'])->name('tracking.create')->middleware('role:admin,operator');
    Route::post('/shipments/{shipment}/events', [TrackingController::class, 'store'])->name('tracking.store')->middleware('role:admin,operator');

    // Exceptions
    Route::get('/exceptions', [ExceptionWebController::class, 'index'])->name('exceptions.index')->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}/exceptions/create', [ExceptionWebController::class, 'create'])->name('exceptions.create')->middleware('role:admin,operator');
    Route::post('/shipments/{shipment}/exceptions', [ExceptionWebController::class, 'store'])->name('exceptions.store')->middleware('role:admin,operator');
    Route::patch('/exceptions/{exception}/resolve', [ExceptionWebController::class, 'resolve'])->name('exceptions.resolve')->middleware('role:admin,operator');

    // Notifications
    Route::get('/notifications', [NotificationWebController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationWebController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationWebController::class, 'markAllRead'])->name('notifications.read-all');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::resource('carriers', CarrierWebController::class);
        Route::resource('locations', LocationWebController::class);
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
