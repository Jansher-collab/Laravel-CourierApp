<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipment_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->foreignId('updated_by')->constrained('users')->onDelete('restrict');
            $table->enum('status', [
                'booked',
                'in_transit',
                'out_for_delivery',
                'delivered',
                'returned',
                'cancelled'
            ]);
            $table->string('location', 150)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamp('status_time')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_statuses');
    }
};