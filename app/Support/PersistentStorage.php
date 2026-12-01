<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class PersistentStorage
{
    /**
     * Resolve a deploy-safe directory outside public_html on Hostinger/cPanel when available,
     * falling back to storage/app (which is Git-ignored).
     */
    public static function baseDir(): string
    {
        $configured = env('PERSISTENT_DATA_DIR');
        if (is_string($configured) && $configured !== '') {
            return rtrim($configured, '/\\');
        }

        $basePath = base_path();
        $parentDir = dirname($basePath);
        if (basename($basePath) === 'public_html' && is_dir($parentDir) && is_writable($parentDir)) {
            $externalDir = $parentDir . DIRECTORY_SEPARATOR . 'nkd_persistent_data';
            if (!is_dir($externalDir)) {
                @mkdir($externalDir, 0755, true);
            }
            if (is_dir($externalDir) && is_writable($externalDir)) {
                return $externalDir;
            }
        }

        return storage_path('app');
    }

    public static function databasePath(): string
    {
        return self::baseDir() . DIRECTORY_SEPARATOR . 'persistent_database.sqlite';
    }

    public static function externalUploadsDir(): ?string
    {
        $baseDir = self::baseDir();
        if ($baseDir === storage_path('app')) {
            return null;
        }

        $dir = $baseDir . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return is_dir($dir) && is_writable($dir) ? $dir : null;
    }

    public static function backupProductMedia(string $filename): void
    {
        $externalDir = self::externalUploadsDir();
        if (!$externalDir) {
            return;
        }

        $source = public_path('uploads/products/' . $filename);
        $target = $externalDir . DIRECTORY_SEPARATOR . $filename;
        if (is_file($source) && !is_file($target)) {
            @copy($source, $target);
        }
    }

    public static function deleteProductMediaBackup(string $relativePath): void
    {
        $externalDir = self::externalUploadsDir();
        if (!$externalDir) {
            return;
        }

        $filename = basename($relativePath);
        if ($filename === '' || str_contains($filename, '..')) {
            return;
        }

        $target = $externalDir . DIRECTORY_SEPARATOR . $filename;
        if (is_file($target)) {
            @unlink($target);
        }
    }

    public static function restoreProductMediaIfBackedUp(string $filename): ?string
    {
        if ($filename === '' || str_contains($filename, '..') || str_contains($filename, '/') || str_contains($filename, '\\')) {
            return null;
        }

        $publicPath = public_path('uploads/products/' . $filename);
        if (is_file($publicPath)) {
            return $publicPath;
        }

        $externalDir = self::externalUploadsDir();
        if (!$externalDir) {
            return null;
        }

        $backupPath = $externalDir . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($backupPath)) {
            return null;
        }

        $publicDir = dirname($publicPath);
        if (!File::isDirectory($publicDir)) {
            File::makeDirectory($publicDir, 0755, true);
        }
        @copy($backupPath, $publicPath);

        return is_file($publicPath) ? $publicPath : $backupPath;
    }
}
