<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shipment_id')->nullable()->constrained('shipments')->cascadeOnDelete();
                $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('recipient_email', 100);
                $table->string('recipient_name', 150)->nullable();
                $table->string('subject', 255)->nullable();
                $table->text('message')->nullable();
                $table->enum('status', ['sent', 'failed'])->default('sent');
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};