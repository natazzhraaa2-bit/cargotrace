<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('event_code', 30)->nullable()->comment('Carrier-specific event code');
            $table->enum('status', [
                'draft',
                'pending',
                'picked_up',
                'in_transit',
                'at_customs',
                'out_for_delivery',
                'delivered',
                'failed_delivery',
                'returned',
                'cancelled',
                'on_hold'
            ]);
            $table->string('description');
            $table->text('details')->nullable();
            $table->timestamp('occurred_at');
            $table->string('vessel_name')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('vehicle_plate')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('source', ['manual', 'api', 'system'])->default('system');
            $table->json('raw_data')->nullable()->comment('Raw API response data');
            $table->timestamps();

            $table->index(['shipment_id', 'occurred_at']);
            $table->index('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
