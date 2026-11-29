<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Admin or Staff
            $table->string('type'); // 'inward', 'adjustment', 'order_deduction', 'order_restock', 'spoilage'
            $table->decimal('quantity_change', 10, 2); // can be positive or negative
            $table->decimal('stock_after', 10, 2);
            $table->string('reference_type')->nullable(); // e.g. 'order', 'manual'
            $table->string('reference_id')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
