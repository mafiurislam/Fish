<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $keepIds = DB::table('products')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(2)
            ->pluck('id')
            ->toArray();

        if (!empty($keepIds)) {
            DB::table('products')->whereNotIn('id', $keepIds)->delete();
        }
    }

    public function down(): void
    {
        // One-time cleanup migration; intentionally non-destructive on rollback.
    }
};
