<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->string('brand')->nullable()->index();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            
            // Product Type: 'loose', 'packaged', 'countable'
            $table->string('product_type')->default('packaged')->index();
            // Base unit: 'kg', 'g', 'litre', 'ml', 'packet', 'pouch', 'box', 'bottle', 'bag', 'piece', 'dozen', 'tray', 'bundle'
            $table->string('base_unit')->default('packet');
            
            // Base price per base unit (e.g. 40.00 per 1 kg for loose vegetables)
            $table->decimal('base_price', 10, 2)->default(0);
            $table->decimal('compare_price', 10, 2)->nullable();
            
            // Weight-based loose vegetables configuration
            $table->boolean('is_loose_weight')->default(false); // If true, allows weight selection (e.g. 250g, 500g, 1kg or custom weight)
            $table->decimal('weight_increment_kg', 8, 3)->default(0.250); // e.g. 0.250 kg = 250g increments
            $table->decimal('min_weight_kg', 8, 3)->default(0.250); // minimum loose weight
            $table->decimal('max_weight_kg', 8, 3)->default(10.000); // maximum loose weight
            
            // Quantity limits for packaged/countable goods
            $table->decimal('min_order_quantity', 8, 2)->default(1);
            $table->decimal('max_order_quantity', 8, 2)->default(20);
            
            // Stock & Inventory
            $table->decimal('stock_quantity', 10, 2)->default(0); // overall product stock
            $table->decimal('low_stock_threshold', 8, 2)->default(5);
            $table->boolean('manage_stock')->default(true);
            $table->boolean('in_stock')->default(true)->index();
            
            // Freshness, Storage & Batch
            $table->string('freshness_info')->nullable(); // e.g., "Handpicked fresh from farm"
            $table->string('storage_tips')->nullable(); // e.g., "Refrigerate below 5°C"
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('country_of_origin')->default('India');
            
            // Badges & Status
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_best_seller')->default(false)->index();
            $table->boolean('is_todays_offer')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            
            // SEO Metadata
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            $table->timestamps();
        });

        // Product Variants (e.g., 500g, 1kg, 2kg, 1L bottle, 5kg bag)
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name'); // e.g. "500g", "1 Kg", "5 Kg Bag", "1 Litre Bottle"
            $table->string('sku')->unique();
            $table->decimal('unit_multiplier', 8, 3)->default(1.000); // For loose: 0.5 for 500g, 1.0 for 1kg. For pack: 1, 2, 5
            $table->string('unit_label')->default('unit'); // "500g", "1kg", "1L", "Pack of 2"
            $table->decimal('price', 10, 2);
            $table->decimal('compare_price', 10, 2)->nullable();
            $table->decimal('stock_quantity', 10, 2)->default(0);
            $table->decimal('min_order_qty', 8, 2)->default(1);
            $table->decimal('max_order_qty', 8, 2)->default(20);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Product Images
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
    }
};
