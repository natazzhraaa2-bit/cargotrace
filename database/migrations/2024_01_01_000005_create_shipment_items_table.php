<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->string('hs_code', 20)->nullable()->comment('Harmonized System code');
            $table->integer('quantity')->default(1);
            $table->string('unit', 20)->default('pcs')->comment('pcs, kg, box, etc.');
            $table->decimal('weight_kg', 10, 3)->nullable();
            $table->decimal('length_cm', 8, 2)->nullable();
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();
            $table->decimal('unit_value', 15, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->boolean('is_dangerous_goods')->default(false);
            $table->string('dangerous_goods_class')->nullable();
            $table->boolean('is_fragile')->default(false);
            $table->boolean('requires_refrigeration')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
