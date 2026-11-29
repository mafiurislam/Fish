<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_pincodes', function (Blueprint $table) {
            $table->id();
            $table->string('pincode', 10)->unique();
            $table->string('area_name');
            $table->string('city')->default('Bangalore');
            $table->string('state')->default('Karnataka');
            $table->decimal('delivery_charge', 8, 2)->default(40.00);
            $table->decimal('min_order_amount', 8, 2)->default(150.00);
            $table->decimal('free_delivery_threshold', 8, 2)->default(499.00);
            $table->integer('estimated_delivery_hours')->default(2); // e.g. 2 hours or express
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('delivery_slots', function (Blueprint $table) {
            $table->id();
            $table->string('slot_name'); // e.g., "Early Morning (6:30 AM - 9:30 AM)"
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('max_orders')->default(25);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_slots');
        Schema::dropIfExists('delivery_pincodes');
    }
};
