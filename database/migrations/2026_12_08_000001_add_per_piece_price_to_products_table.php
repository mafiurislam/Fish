<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'per_piece_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('per_piece_price', 10, 2)->nullable()->after('base_price');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'per_piece_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('per_piece_price');
            });
        }
    }
};
