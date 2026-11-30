<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->string('reference_number')->nullable()->index();
            $table->foreignId('carrier_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('origin_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('current_location_id')->nullable()->constrained('locations')->nullOnDelete();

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
            ])->default('draft');

            $table->enum('service_type', ['standard', 'express', 'economy', 'overnight'])->default('standard');
            $table->enum('transport_mode', ['air', 'sea', 'land', 'multimodal'])->default('sea');

            $table->decimal('weight_kg', 10, 3)->nullable();
            $table->decimal('volume_cbm', 10, 4)->nullable();
            $table->integer('packages_count')->default(1);

            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('estimated_arrival')->nullable();
            $table->timestamp('actual_arrival')->nullable();
            $table->integer('eta_delay_days')->default(0)->comment('Positive = delay, Negative = early');

            $table->decimal('declared_value', 15, 2)->nullable();
            $table->string('declared_currency', 3)->default('USD');
            $table->boolean('insurance_required')->default(false);

            $table->text('notes')->nullable();
            $table->text('special_instructions')->nullable();

            $table->string('incoterm', 10)->nullable()->comment('EXW, FOB, CIF, etc.');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'carrier_id']);
            $table->index(['customer_id', 'status']);
            $table->index('estimated_arrival');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
