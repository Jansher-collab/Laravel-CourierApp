<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\AuditLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Courier Management System
|--------------------------------------------------------------------------
| Prefix:      /api/v1
| Auth:         Laravel Sanctum (token-based)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ── Public Routes (no auth required) ─────────────────────────────────

    Route::post('/auth/login', [AuthController::class, 'login']);

    // Public shipment tracking
    Route::get('/track/{consignmentNo}', [TrackingController::class, 'show'])
         ->name('api.tracking.show');

    // ── Authenticated Routes ──────────────────────────────────────────────

    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me',      [AuthController::class, 'me']);

        // ── Shipments ─────────────────────────────────────────────────────

        // Admin + Agent: list shipments
        Route::get('/shipments', [ShipmentController::class, 'index'])
             ->middleware('api.role:admin,agent');

        // Admin only: create shipment
        Route::post('/shipments', [ShipmentController::class, 'store'])
             ->middleware('api.role:admin');

        // Admin + Agent: view single shipment
        Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
             ->middleware('api.role:admin,agent');

        // Admin only: update shipment details
        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])
             ->middleware('api.role:admin');

        // Admin + Agent: update shipment status
        Route::post('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
             ->middleware('api.role:admin,agent');

        // Admin only: assign agent to shipment
        Route::post('/shipments/{shipment}/assign', [ShipmentController::class, 'assignAgent'])
             ->middleware('api.role:admin');

        // ── Analytics (Admin only) ────────────────────────────────────────

        Route::prefix('analytics')->middleware('api.role:admin')->group(function () {
            Route::get('/dashboard',         [AnalyticsController::class, 'dashboard']);
            Route::get('/agent-performance', [AnalyticsController::class, 'agentPerformance']);
            Route::get('/agent-revenue',     [AnalyticsController::class, 'agentRevenue']);
            Route::get('/delayed-shipments', [AnalyticsController::class, 'delayedShipments']);
        });

        // ── Reports (Admin only) ──────────────────────────────────────────

        Route::prefix('reports')->middleware('api.role:admin')->group(function () {
            Route::get('/shipments', [ReportController::class, 'shipments']);
            Route::get('/revenue',   [ReportController::class, 'revenue']);
            Route::get('/agents',    [ReportController::class, 'agents']);
            Route::get('/delayed',   [ReportController::class, 'delayed']);
        });

        // ── Audit Logs (Admin only) ───────────────────────────────────────

        Route::prefix('audit')->middleware('api.role:admin')->group(function () {
            Route::get('/',                     [AuditLogController::class, 'index']);
            Route::get('/shipments/{shipment}', [AuditLogController::class, 'forShipment']);
            Route::get('/users/{user}',         [AuditLogController::class, 'forUser']);
        });
    });
});