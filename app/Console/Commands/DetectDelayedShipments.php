<?php

namespace App\Console\Commands;

use App\Models\Shipment;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DetectDelayedShipments extends Command
{
    protected $signature   = 'shipments:detect-delays
                                {--dry-run : Log without sending notifications}';

    protected $description = 'Detect shipments past expected delivery date and trigger delay alerts';

    public function handle(NotificationService $notificationService): int
    {
        $this->info('Scanning for delayed shipments...');

        $delayed = Shipment::with([
            'sender',
            'receiver',
            'agent',
            'latestStatus',
        ])
        ->whereNotNull('expected_delivery')
        ->whereDate('expected_delivery', '<', Carbon::today())
        ->whereNotIn('status', ['delivered', 'returned', 'cancelled'])
        ->get();

        if ($delayed->isEmpty()) {
            $this->info('No delayed shipments found.');
            return self::SUCCESS;
        }

        $this->info("Found {$delayed->count()} delayed shipment(s).");
        $this->newLine();

        $bar = $this->output->createProgressBar($delayed->count());
        $bar->start();

        foreach ($delayed as $shipment) {
            $delayedByDays = (int) Carbon::today()->diffInDays($shipment->expected_delivery);

            if ($this->option('dry-run')) {
                $this->newLine();
                $this->line(
                    "  [DRY RUN] #{$shipment->consignment_no} — " .
                    "delayed by {$delayedByDays} day(s) — " .
                    "Agent: " . ($shipment->agent?->name ?? 'Unassigned')
                );
            } else {
                $notificationService->onShipmentDelayed($shipment, $delayedByDays);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Done.');

        return self::SUCCESS;
    }
}