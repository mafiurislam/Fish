<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('badge')->nullable(); // e.g. "Weekend Special", "Flat 25% Off"
            $table->string('image_path')->nullable();
            $table->string('button_text')->default('Shop Now');
            $table->string('button_link')->default('/products');
            $table->string('bg_gradient')->nullable(); // CSS gradient classes
            $table->string('position')->default('hero_slider'); // 'hero_slider', 'promo_strip', 'featured_banner'
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
