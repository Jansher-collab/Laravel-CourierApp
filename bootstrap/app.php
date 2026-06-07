<?php

use App\Console\Commands\DetectDelayedShipments;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\RoleMiddleware;
use App\Services\AuditService;
use App\Services\NotificationService;
use App\Services\ReportService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'     => RoleMiddleware::class,  // web routes
            'api.role' => CheckRole::class,        // api routes
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('shipments:detect-delays')->dailyAt('08:00');
    })
    ->withBindings([
        AuditService::class => fn () => new AuditService(),

        NotificationService::class => fn ($app) => new NotificationService(
            $app->make(AuditService::class),
        ),

        ReportService::class => fn () => new ReportService(),
    ])
    ->withCommands([
        DetectDelayedShipments::class,
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();