<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Who performed the action (null = system/scheduler)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // e.g. shipment_created, status_updated, agent_assigned
            $table->string('action', 80)->index();

            // Which shipment this action is about
            $table->foreignId('shipment_id')
                  ->nullable()
                  ->constrained('shipments')
                  ->cascadeOnDelete();

            // State before and after the action
            $table->json('before')->nullable();
            $table->json('after')->nullable();

            // Request context
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Any extra data
            $table->json('meta')->nullable();

            $table->timestamp('performed_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};