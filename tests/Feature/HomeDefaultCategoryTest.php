<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeDefaultCategoryTest extends TestCase
{
    use RefreshDatabase;

    private Category $aquaticFish;
    private Category $cosmetic;
    private Category $grocery;

    protected function setUp(): void
    {
        parent::setUp();

        $this->aquaticFish = Category::firstOrCreate(
            ['slug' => 'aquatic-fish'],
            [
                'name' => 'Aquatic Fish',
                'description' => 'Live aquarium fish',
                'image' => 'images/categories/betta-fish.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $this->cosmetic = Category::firstOrCreate(
            ['slug' => 'cosmetic'],
            [
                'name' => 'Cosmetic',
                'description' => 'Skincare & beauty',
                'image' => 'images/categories/cosmetic.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $this->grocery = Category::firstOrCreate(
            ['slug' => 'grocery'],
            [
                'name' => 'Grocery',
                'description' => 'Daily grocery items',
                'image' => 'images/categories/grocery.jpg',
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        Product::create([
            'category_id' => $this->aquaticFish->id,
            'name' => 'Royal Blue Betta Fish',
            'slug' => 'royal-blue-betta-fish',
            'sku' => 'TEST-FISH-001',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 299.00,
            'stock_quantity' => 10,
            'in_stock' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $this->cosmetic->id,
            'name' => 'Glow Serum Test Item',
            'slug' => 'glow-serum-test-item',
            'sku' => 'TEST-COS-001',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 349.00,
            'stock_quantity' => 10,
            'in_stock' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $this->grocery->id,
            'name' => 'Basmati Rice Test Item',
            'slug' => 'basmati-rice-test-item',
            'sku' => 'TEST-GRO-001',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 145.00,
            'stock_quantity' => 10,
            'in_stock' => true,
            'is_active' => true,
        ]);
    }

    public function test_homepage_automatically_selects_aquatic_fish_and_shows_only_its_products(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $response->assertViewHas('selectedCategory', fn ($cat) => $cat && $cat->slug === 'aquatic-fish');
        $response->assertSee('Aquatic Fish — NKD Aquatic Fish');
        $response->assertSee('Royal Blue Betta Fish');
        $response->assertDontSee('Glow Serum Test Item');
        $response->assertDontSee('Basmati Rice Test Item');

        // Active visual highlight (green ring + underline bar)
        $response->assertSee('border-2 border-emerald-600 ring-4 ring-emerald-500/25', false);
        $response->assertSee('<span class="mt-1 w-5 h-1 rounded-full bg-emerald-600"></span>', false);

        // Canonical remains root homepage URL
        $response->assertSee('<link rel="canonical" href="' . url('/') . '">', false);
    }

    public function test_clicking_another_category_switches_products_accordingly(): void
    {
        $response = $this->get('/?category=cosmetic');
        $response->assertOk();

        $response->assertViewHas('selectedCategory', fn ($cat) => $cat && $cat->slug === 'cosmetic');
        $response->assertSee('Cosmetic — NKD Aquatic Fish');
        $response->assertSee('Glow Serum Test Item');
        $response->assertDontSee('Royal Blue Betta Fish');
        $response->assertDontSee('Basmati Rice Test Item');
    }

    public function test_show_all_displays_products_from_all_categories(): void
    {
        $response = $this->get('/?category=all');
        $response->assertOk();

        $response->assertViewHas('selectedCategory', null);
        $response->assertSee('Royal Blue Betta Fish');
        $response->assertSee('Glow Serum Test Item');
        $response->assertSee('Basmati Rice Test Item');
    }
}
