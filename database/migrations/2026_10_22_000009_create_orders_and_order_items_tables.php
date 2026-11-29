<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. GB-2026-10001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            // Customer details snapshot
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            
            // Delivery Address snapshot
            $table->string('recipient_name')->nullable();
            $table->string('delivery_phone')->nullable();
            $table->string('address_line1');
            $table->string('address_line2')->nullable();
            $table->string('landmark')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode', 10)->index();
            $table->string('address_type')->default('home');
            
            // Schedule & Notes
            $table->date('delivery_date')->nullable();
            $table->string('delivery_slot')->nullable();
            $table->text('delivery_notes')->nullable();
            
            // Financial Breakdown
            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('total_amount', 10, 2);
            
            // Payment info
            $table->string('payment_method')->default('cod'); // cod, razorpay, online_simulated
            $table->string('payment_status')->default('pending'); // pending, paid, failed, refunded
            $table->string('payment_transaction_id')->nullable();
            $table->json('payment_payload')->nullable();
            
            // Order Status:
            // pending, confirmed, processing, packed, ready_for_dispatch, out_for_delivery, delivered, cancelled, refund_pending, refunded
            $table->string('order_status')->default('pending')->index();
            
            // Cancellation & Refund
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->string('refund_status')->nullable(); // pending, processed
            
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            
            // Immutable snapshot fields
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->string('unit_label')->nullable(); // e.g. "500g", "1 Kg", "1L Bottle"
            $table->string('product_type')->default('packaged'); // loose, packaged, countable
            $table->string('image_url')->nullable();
            
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('weight_kg', 8, 3)->nullable(); // e.g. 0.500 kg
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->text('comment')->nullable();
            $table->foreignId('changed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
