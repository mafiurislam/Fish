<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CatalogCategoryBootstrap
{
    private const FLAG_KEY = 'main_categories_v1_ready';

    private const LEGACY_FISH_SLUGS = [
        'betta-fish',
        'goldfish',
        'guppy-fish',
        'angelfish',
        'molly-fish',
        'tetra-fish',
        'discus-fish',
        'oscar-fish',
        'cichlid-fish',
        'koi-fish',
        'arowana-fish',
        'gourami-fish',
    ];

    /**
     * One-time idempotent setup that organizes the storefront into the 3 main circular categories
     * (Aquatic Fish, Cosmetic, Grocery), moves existing fish products under Aquatic Fish without
     * losing any admin-uploaded items, and seeds sample Cosmetic & Grocery products.
     */
    public static function ensureInitialized(): void
    {
        if (
            !Schema::hasTable('store_settings')
            || !Schema::hasTable('categories')
            || !Schema::hasTable('products')
            || !Schema::hasTable('product_images')
        ) {
            return;
        }

        $alreadyReady = DB::table('store_settings')
            ->where('key', self::FLAG_KEY)
            ->value('value');

        if ($alreadyReady === '1') {
            return;
        }

        DB::transaction(function () {
            // 1. Aquatic Fish (First)
            $aquaticFish = Category::firstOrCreate(
                ['slug' => 'aquatic-fish'],
                [
                    'parent_id' => null,
                    'name' => 'Aquatic Fish',
                    'description' => 'Healthy live ornamental & aquarium fish with 100% live arrival guarantee.',
                    'image' => 'images/categories/betta-fish.jpg',
                    'icon' => '🐟',
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );
            $aquaticFish->update([
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => 1,
                'image' => $aquaticFish->image ?: 'images/categories/betta-fish.jpg',
            ]);

            // 2. Cosmetic (Second)
            $cosmetic = Category::firstOrCreate(
                ['slug' => 'cosmetic'],
                [
                    'parent_id' => null,
                    'name' => 'Cosmetic',
                    'description' => 'Premium skincare, serums, lipsticks, and daily beauty essentials.',
                    'image' => 'images/categories/cosmetic.jpg',
                    'icon' => '💄',
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );
            $cosmetic->update([
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => 2,
                'image' => $cosmetic->image ?: 'images/categories/cosmetic.jpg',
            ]);

            // 3. Grocery (Third)
            $grocery = Category::firstOrCreate(
                ['slug' => 'grocery'],
                [
                    'parent_id' => null,
                    'name' => 'Grocery',
                    'description' => 'Everyday kitchen staples, atta, basmati rice, cooking oil, and pure ghee.',
                    'image' => 'images/categories/grocery.jpg',
                    'icon' => '🛒',
                    'is_active' => true,
                    'sort_order' => 3,
                ]
            );
            $grocery->update([
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => 3,
                'image' => $grocery->image ?: 'images/categories/grocery.jpg',
            ]);

            // Move all existing products from legacy fish species categories into Aquatic Fish
            $legacyIds = Category::whereIn('slug', self::LEGACY_FISH_SLUGS)->pluck('id')->all();
            if (!empty($legacyIds)) {
                Product::whereIn('category_id', $legacyIds)->update([
                    'category_id' => $aquaticFish->id,
                    'subcategory_id' => null,
                ]);
                Product::whereIn('subcategory_id', $legacyIds)->update([
                    'subcategory_id' => null,
                ]);
                Category::whereIn('id', $legacyIds)->delete();
            }

            // Ensure no product is left uncategorized
            Product::whereNull('category_id')->update(['category_id' => $aquaticFish->id]);

            // Seed Cosmetic products if none exist in Cosmetic
            if (Product::where('category_id', $cosmetic->id)->count() === 0) {
                $cosmeticProducts = [
                    [
                        'name' => 'Vitamin C Glow Face Serum (30ml)',
                        'slug' => 'cosmetic-vitamin-c-serum',
                        'brand' => 'GlowCare Cosmetics',
                        'base_price' => 349,
                        'compare_price' => 449,
                        'stock_quantity' => 50,
                        'description' => 'Brightening Vitamin C face serum enriched with hyaluronic acid for radiant, hydrated skin.',
                        'image_path' => 'images/products/cosmetic-vitamin-c-serum.jpg',
                    ],
                    [
                        'name' => 'Velvet Matte Lipstick & Compact Set',
                        'slug' => 'cosmetic-matte-lipstick-kit',
                        'brand' => 'GlamRose Beauty',
                        'base_price' => 499,
                        'compare_price' => 649,
                        'stock_quantity' => 40,
                        'description' => 'Long-lasting velvet matte lipsticks paired with an oil-control pressed compact powder.',
                        'image_path' => 'images/products/cosmetic-matte-lipstick-kit.jpg',
                    ],
                ];

                foreach ($cosmeticProducts as $item) {
                    self::createSeedProduct($cosmetic->id, $item);
                }
            }

            // Seed Grocery products if none exist in Grocery
            if (Product::where('category_id', $grocery->id)->count() === 0) {
                $groceryProducts = [
                    [
                        'name' => 'Aashirvaad Shudh Chakki Atta (5 kg)',
                        'slug' => 'aashirvaad-shudh-chakki-atta-5kg',
                        'brand' => 'Aashirvaad',
                        'base_price' => 265,
                        'compare_price' => 295,
                        'stock_quantity' => 100,
                        'description' => '100% pure whole wheat chakki atta for soft, fluffy rotis every day.',
                        'image_path' => 'images/products/aashirvaad-atta.jpg',
                    ],
                    [
                        'name' => 'India Gate Classic Basmati Rice (1 kg)',
                        'slug' => 'india-gate-classic-basmati-rice-1kg',
                        'brand' => 'India Gate',
                        'base_price' => 145,
                        'compare_price' => 170,
                        'stock_quantity' => 80,
                        'description' => 'Aged extra-long grain aromatic basmati rice ideal for biryani and pulao.',
                        'image_path' => 'images/products/basmati-rice.jpg',
                    ],
                    [
                        'name' => 'Fortune Sunlite Refined Oil (1 L)',
                        'slug' => 'fortune-sunlite-refined-oil-1l',
                        'brand' => 'Fortune',
                        'base_price' => 135,
                        'compare_price' => 155,
                        'stock_quantity' => 90,
                        'description' => 'Light and healthy refined sunflower cooking oil fortified with Vitamins A & D.',
                        'image_path' => 'images/products/fortune-oil.jpg',
                    ],
                    [
                        'name' => 'Amul Pure Desi Ghee (500 ml)',
                        'slug' => 'amul-pure-desi-ghee-500ml',
                        'brand' => 'Amul',
                        'base_price' => 320,
                        'compare_price' => 355,
                        'stock_quantity' => 60,
                        'description' => 'Rich, granular pure desi ghee made from fresh cream with authentic aroma.',
                        'image_path' => 'images/products/amul-ghee.jpg',
                    ],
                ];

                foreach ($groceryProducts as $item) {
                    self::createSeedProduct($grocery->id, $item);
                }
            }

            // Record one-time completion flag so future admin edits/deletes are never overwritten
            DB::table('store_settings')->updateOrInsert(
                ['key' => self::FLAG_KEY],
                [
                    'value' => '1',
                    'group' => 'general',
                    'type' => 'string',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        });
    }

    private static function createSeedProduct(int $categoryId, array $item): void
    {
        $slug = $item['slug'];
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        $product = Product::create([
            'category_id' => $categoryId,
            'name' => $item['name'],
            'slug' => $slug,
            'sku' => 'SKU-' . strtoupper(Str::random(8)),
            'brand' => $item['brand'],
            'short_description' => $item['description'],
            'description' => $item['description'],
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => $item['base_price'],
            'compare_price' => $item['compare_price'] ?? null,
            'is_loose_weight' => false,
            'min_order_quantity' => 1,
            'max_order_quantity' => 9999,
            'stock_quantity' => $item['stock_quantity'],
            'low_stock_threshold' => 5,
            'manage_stock' => true,
            'in_stock' => true,
            'is_active' => true,
        ]);

        // Replace any auto-generated fallback image with the exact intended product image
        ProductImage::where('product_id', $product->id)->delete();
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $item['image_path'],
            'alt_text' => $product->name,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
    }
}
