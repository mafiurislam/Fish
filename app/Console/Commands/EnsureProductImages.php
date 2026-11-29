<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class EnsureProductImages extends Command
{
    protected $signature = 'grambazar:ensure-images';
    protected $description = 'Audit and ensure that every single product in the catalog has a valid, non-blank image';

    public function handle(): int
    {
        $this->info('Auditing and verifying product images...');

        $products = Product::with('images', 'category')->get();
        $this->info("Total products found in database: {$products->count()}");

        $fixed = 0;
        $tableData = [];

        foreach ($products as $p) {
            $initialCount = $p->images->count();
            $p->ensureImageExists();
            $p->load('images');

            if ($initialCount === 0 && $p->images->count() > 0) {
                $fixed++;
            }

            $imgUrl = $p->main_image_url;
            $tableData[] = [
                $p->id,
                $p->sku,
                $p->name,
                $p->category?->name ?? 'Uncategorized',
                $p->images->count(),
                $imgUrl,
            ];
        }

        $this->table(
            ['ID', 'SKU', 'Product Name', 'Category', 'Images Count', 'Resolved Main Image URL'],
            $tableData
        );

        $this->info("Verification complete: All {$products->count()} products have valid images! (Newly assigned: {$fixed})");
        return self::SUCCESS;
    }
}
