<?php

use App\Support\CatalogCategoryBootstrap;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        CatalogCategoryBootstrap::ensureInitialized();
    }

    public function down(): void
    {
        // Intentionally non-destructive on rollback.
    }
};
