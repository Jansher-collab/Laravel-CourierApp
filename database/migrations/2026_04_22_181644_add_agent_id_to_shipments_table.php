<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('shipments', 'agent_id')) {
            Schema::table('shipments', function (Blueprint $table) {

                $table->foreignId('agent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('shipments', 'agent_id')) {
            Schema::table('shipments', function (Blueprint $table) {

                $table->dropForeign(['agent_id']);
                $table->dropColumn('agent_id');

            });
        }
    }
};