<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();

            $table->enum('type', [
                'delay',
                'damage',
                'lost',
                'customs_hold',
                'address_issue',
                'weather',
                'mechanical',
                'documentation',
                'payment',
                'other'
            ]);
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['open', 'investigating', 'resolved', 'closed'])->default('open');

            $table->string('title');
            $table->text('description');
            $table->text('resolution_notes')->nullable();
            $table->integer('delay_days')->default(0)->comment('Additional delay caused by this exception');

            $table->timestamp('occurred_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('expected_resolution_at')->nullable();

            $table->timestamps();
            $table->index(['shipment_id', 'status']);
            $table->index(['status', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_exceptions');
    }
};
