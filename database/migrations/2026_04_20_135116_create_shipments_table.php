<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('consignment_no', 30)->unique();
            $table->foreignId('sender_customer_id')->constrained('customers')->onDelete('restrict');
            $table->foreignId('receiver_customer_id')->constrained('customers')->onDelete('restrict');
            $table->foreignId('agent_id')->nullable()->constrained('agents')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');

            // Package details
            $table->string('description')->nullable();
            $table->decimal('weight', 8, 2)->default(0);
            $table->enum('weight_unit', ['kg', 'lbs'])->default('kg');
            $table->integer('pieces')->default(1);
            $table->enum('shipment_type', ['document', 'parcel', 'fragile', 'bulk'])->default('parcel');

            // Locations
            $table->string('origin_city', 100);
            $table->string('destination_city', 100);
            $table->string('origin_address')->nullable();
            $table->string('destination_address')->nullable();

            // Financial
            $table->decimal('charges', 10, 2)->default(0);
            $table->decimal('cod_amount', 10, 2)->default(0);
            $table->enum('payment_type', ['prepaid', 'cod', 'credit'])->default('prepaid');
            $table->boolean('is_paid')->default(false);

            // Status
            $table->enum('status', [
                'booked',
                'in_transit',
                'out_for_delivery',
                'delivered',
                'returned',
                'cancelled'
            ])->default('booked');

            $table->date('expected_delivery')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};