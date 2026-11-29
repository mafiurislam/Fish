<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AquaticStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $cat = Category::create([
            'name' => 'Betta Fish',
            'slug' => 'betta-fish',
            'description' => 'Show grade bettas',
            'image_path' => 'images/categories/betta-fish.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Red Halfmoon Betta',
            'slug' => 'red-halfmoon-betta',
            'category_id' => $cat->id,
            'base_price' => 499.00,
            'product_type' => 'packaged',
            'base_unit' => 'fish',
            'stock_quantity' => 10,
            'in_stock' => true,
            'is_active' => true,
            'sku' => 'BETTA-RHM-001',
            'short_description' => 'Vibrant red halfmoon betta',
            'description' => 'Beautiful show-grade specimen',
        ]);

        Banner::create([
            'title' => 'Show Grade Betta Fish',
            'subtitle' => 'Explore bettas',
            'badge' => 'Live Arrival',
            'image_path' => 'images/banners/banner-betta-fish.jpg',
            'is_active' => true,
            'display_order' => 1,
        ]);
    }

    public function test_aquatic_homepage_renders_cleanly()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('GramBazar Aquatic');
        $response->assertSee('Show Grade Betta Fish');
        $response->assertSee('Shop By Category');
    }

    public function test_category_show_renders()
    {
        $response = $this->get('/categories/betta-fish');
        $response->assertStatus(200);
        $response->assertSee('Betta Fish');
        $response->assertSee('Red Halfmoon Betta');
    }

    public function test_product_detail_page_loads()
    {
        $response = $this->get('/products/red-halfmoon-betta');
        $response->assertStatus(200);
        $response->assertSee('Red Halfmoon Betta');
        $response->assertSee('499');
        $response->assertSee('Quarantined');
        $response->assertSee('Live Arrival');
    }

    public function test_search_suggestions_api()
    {
        $response = $this->getJson('/api/search-suggestions?q=Betta');
        $response->assertStatus(200);
        $response->assertJsonStructure(['suggestions']);
        $suggestions = $response->json('suggestions');
        $this->assertCount(1, $suggestions);
        $this->assertEquals('Red Halfmoon Betta', $suggestions[0]['name']);
    }

    public function test_cart_add_and_summary()
    {
        $product = Product::where('slug', 'red-halfmoon-betta')->first();

        $response = $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertEquals(1, $response->json('summary.items_count'));
    }
}
