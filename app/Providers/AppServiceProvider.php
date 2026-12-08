<?php

namespace App\Providers;

use App\Support\CatalogCategoryBootstrap;
use App\Support\PersistentStorage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ensurePersistentSqliteDatabase();

        if (!$this->app->runningUnitTests()) {
            try {
                $this->ensureProductPerPiecePriceColumn();
                CatalogCategoryBootstrap::ensureInitialized();
            } catch (\Throwable $e) {
                // Ignore during initial schema creation before migrations run
            }
        }
    }

    /**
     * Ensure existing deploy-safe persistent databases automatically get the
     * per_piece_price column without requiring manual CLI migrations on shared hosting.
     */
    private function ensureProductPerPiecePriceColumn(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'per_piece_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('per_piece_price', 10, 2)->nullable()->after('base_price');
            });
        }
    }

    /**
     * Keep live SQLite data in a deploy-safe persistent path (outside public_html
     * on Hostinger/cPanel, or storage/app/persistent_database.sqlite otherwise)
     * so Git deployments can never overwrite or wipe products, videos, orders, or settings.
     */
    private function ensurePersistentSqliteDatabase(): void
    {
        if (config('database.default') !== 'sqlite') {
            return;
        }

        $configuredDb = (string) config('database.connections.sqlite.database');
        if ($configuredDb === ':memory:' || $this->app->runningUnitTests()) {
            return;
        }

        $repoDb = database_path('database.sqlite');
        $normalizedConfigured = str_replace('\\', '/', $configuredDb);

        $isUsingRepoDb = $configuredDb === ''
            || $configuredDb === $repoDb
            || str_ends_with($normalizedConfigured, 'database/database.sqlite')
            || (file_exists($configuredDb) && file_exists($repoDb) && realpath($configuredDb) === realpath($repoDb));

        if (!$isUsingRepoDb) {
            return;
        }

        $persistentDb = PersistentStorage::databasePath();
        $legacyStorageDb = storage_path('app/persistent_database.sqlite');

        if (!file_exists($persistentDb)) {
            $dir = dirname($persistentDb);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            if ($persistentDb !== $legacyStorageDb && file_exists($legacyStorageDb)) {
                @copy($legacyStorageDb, $persistentDb);
            } elseif (file_exists($repoDb)) {
                @copy($repoDb, $persistentDb);
            } else {
                @touch($persistentDb);
            }
        }

        if (file_exists($persistentDb)) {
            config(['database.connections.sqlite.database' => $persistentDb]);
            DB::purge('sqlite');
        }
    }
}
