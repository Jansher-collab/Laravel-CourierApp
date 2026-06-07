<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AgentController;


// ─── Public routes ────────────────────────────────────────────────────────────

Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/track', [App\Http\Controllers\PublicTrackingController::class, 'index'])->name('tracking.index');
Route::post('/track', [App\Http\Controllers\PublicTrackingController::class, 'track'])
    ->middleware('throttle:20,1')
    ->name('tracking.search');

require __DIR__.'/auth.php';

// ─── Role redirect after login ────────────────────────────────────────────────

Route::middleware('auth')->get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'agent' => redirect()->route('agent.dashboard'),
        default => redirect()->route('user.dashboard'),
    };
})->name('dashboard');

// ─── Admin routes ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    // Agent approvals
   // Agent approvals
Route::get('/agents/approvals', [App\Http\Controllers\Admin\AgentApprovalController::class, 'index'])->name('agents.approvals');
Route::patch('/agents/{agent}/approve', [App\Http\Controllers\Admin\AgentApprovalController::class, 'approve'])->name('agents.approve');
Route::patch('/agents/{agent}/reject', [App\Http\Controllers\Admin\AgentApprovalController::class, 'reject'])->name('agents.reject');
    // Shipments
    Route::resource('shipments', App\Http\Controllers\Admin\ShipmentController::class);
    Route::post('shipments/{shipment}/status',       [App\Http\Controllers\Admin\ShipmentController::class, 'updateStatus'])->name('shipments.updateStatus');
    Route::post('shipments/{shipment}/assign-agent', [App\Http\Controllers\Admin\ShipmentController::class, 'assignAgent'])->name('shipments.assignAgent');
    
    Route::get('shipments/{shipment}/print',         [App\Http\Controllers\Admin\ShipmentController::class, 'print'])->name('shipments.print');

    // Agents
    Route::resource('agents', App\Http\Controllers\Admin\AgentController::class);
    Route::patch('agents/{agent}/toggle-status', [App\Http\Controllers\Admin\AgentController::class, 'toggleStatus'])->name('agents.toggleStatus');

    // Customers
    Route::resource('customers', App\Http\Controllers\Admin\CustomerController::class);

    // Reports
    Route::get('/reports',         [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/revenue', [App\Http\Controllers\Admin\ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/agents',  [App\Http\Controllers\Admin\ReportController::class, 'agents'])->name('reports.agents');
    Route::get('/reports/delayed', [App\Http\Controllers\Admin\ReportController::class, 'delayed'])->name('reports.delayed');

    // Email / SMS logs
    Route::get('/emails',        [App\Http\Controllers\Admin\EmailController::class, 'index'])->name('emails.index');
    Route::post('/emails/send',  [App\Http\Controllers\Admin\EmailController::class, 'send'])->name('emails.send');

    // Analytics (JSON endpoints for charts)
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/revenue',       [App\Http\Controllers\Admin\DashboardController::class, 'agentRevenue'])->name('revenue');
        Route::get('/agents',        [App\Http\Controllers\Admin\DashboardController::class, 'agentPerformance'])->name('agents');
        Route::get('/delivery-time', [App\Http\Controllers\Admin\DashboardController::class, 'deliveryTimeStats'])->name('deliveryTime');
        Route::get('/delays',        [App\Http\Controllers\Admin\DashboardController::class, 'delayedShipments'])->name('delays');
    });
});

// ─── Agent routes ─────────────────────────────────────────────────────────────
// Agent registration
Route::get('/agent/register', [App\Http\Controllers\Auth\AgentRegistrationController::class, 'showForm'])->name('agent.register');
Route::post('/agent/register', [App\Http\Controllers\Auth\AgentRegistrationController::class, 'register'])->name('agent.register.submit');
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Agent\DashboardController::class, 'index'])->name('dashboard');

    // Shipments — no create/store (admin only)
    Route::get('shipments',                    [App\Http\Controllers\Agent\ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('shipments/{shipment}',         [App\Http\Controllers\Agent\ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('shipments/{shipment}/edit',    [App\Http\Controllers\Agent\ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::put('shipments/{shipment}',         [App\Http\Controllers\Agent\ShipmentController::class, 'update'])->name('shipments.update');
    Route::delete('shipments/{shipment}',      [App\Http\Controllers\Agent\ShipmentController::class, 'destroy'])->name('shipments.destroy');
    Route::post('shipments/{shipment}/status', [App\Http\Controllers\Agent\ShipmentController::class, 'updateStatus'])->name('shipments.updateStatus');
    Route::get('shipments/{shipment}/print',   [App\Http\Controllers\Agent\ShipmentController::class, 'print'])->name('shipments.print');
    Route::get('shipments/report/download',    [App\Http\Controllers\Agent\ShipmentController::class, 'downloadReport'])->name('shipments.downloadReport');

    // Email logs
    Route::get('/emails',       [App\Http\Controllers\Agent\EmailController::class, 'index'])->name('emails.index');
    Route::post('/emails/send', [App\Http\Controllers\Agent\EmailController::class, 'send'])->name('emails.send');
});
// ─── User routes ──────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');

    // Shipments history
    Route::get('/shipments', [App\Http\Controllers\User\DashboardController::class, 'shipments'])->name('shipments');

    // Tracking
    Route::get('/track',                  [App\Http\Controllers\User\TrackingController::class, 'index'])->name('track');
    Route::get('/track/search',           [App\Http\Controllers\User\TrackingController::class, 'track'])->name('track.search');
    Route::get('/track/{shipment}/print', [App\Http\Controllers\User\TrackingController::class, 'print'])->name('track.print');

    // Profile
    Route::get('/profile',  [App\Http\Controllers\User\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile',  [App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('password.update');

    

});