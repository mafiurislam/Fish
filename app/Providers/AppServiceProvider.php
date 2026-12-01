<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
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
    }

    /**
     * Keep live SQLite data in storage/app/persistent_database.sqlite (Git-ignored)
     * so Git deployments (e.g., Hostinger auto-deploy) can never overwrite or wipe
     * products, videos, orders, or settings created via the admin dashboard.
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
        $persistentDb = storage_path('app/persistent_database.sqlite');

        $isUsingRepoDb = $configuredDb === ''
            || $configuredDb === $repoDb
            || (file_exists($configuredDb) && file_exists($repoDb) && realpath($configuredDb) === realpath($repoDb));

        if (!$isUsingRepoDb) {
            return;
        }

        if (!file_exists($persistentDb)) {
            $dir = dirname($persistentDb);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (file_exists($repoDb)) {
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
