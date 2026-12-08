<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductPerPiecePriceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->category = Category::firstOrCreate(
            ['slug' => 'aquatic-fish'],
            [
                'name' => 'Aquatic Fish',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
    }

    public function test_admin_create_and_edit_forms_show_per_piece_price_input_with_automatic_label(): void
    {
        $this->actingAs($this->admin);

        $createRes = $this->get(route('admin.products.create'));
        $createRes->assertOk();
        $createRes->assertSee('name="per_piece_price"', false);
        $createRes->assertSee('Per Piece Price');
        $createRes->assertSee('per pieces');

        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Goldfish Pair',
            'slug' => 'goldfish-pair',
            'sku' => 'SKU-PP001',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 200,
            'per_piece_price' => 25,
            'stock_quantity' => 50,
            'min_order_quantity' => 1,
            'max_order_quantity' => 9999,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $editRes = $this->get(route('admin.products.edit', $product->id));
        $editRes->assertOk();
        $editRes->assertSee('name="per_piece_price"', false);
        $editRes->assertSee('value="25"', false);
        $editRes->assertSee('per pieces');
    }

    public function test_admin_can_create_and_update_product_with_per_piece_price_and_display_on_storefront(): void
    {
        $this->actingAs($this->admin);

        $thumbFile = UploadedFile::fake()->image('guppy.jpg');
        $uploadRes = $this->postJson(route('admin.products.media.upload'), [
            'file' => $thumbFile,
            'role' => 'primary',
            'original_name' => 'guppy.jpg',
        ])->assertOk();

        $primaryPath = $uploadRes->json('path');

        // 1. Create product with per_piece_price
        $storeRes = $this->postJson(route('admin.products.store'), [
            'name' => 'Blue Moscow Guppy',
            'category_id' => $this->category->id,
            'base_price' => 300,
            'per_piece_price' => 30,
            'stock_quantity' => 40,
            'min_order_quantity' => 1,
            'uploaded_primary_path' => $primaryPath,
        ]);

        $storeRes->assertOk()->assertJson(['success' => true]);

        $product = Product::where('name', 'Blue Moscow Guppy')->firstOrFail();
        $this->assertEquals(30.00, (float) $product->per_piece_price);
        $this->assertSame('30', $product->formatted_per_piece_price);

        // 2. Verify frontend homepage card, catalog, product detail, and admin index display it
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Blue Moscow Guppy')
            ->assertSee('₹30 per pieces');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('₹30 per pieces');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('₹30 per pieces');

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('₹30 per pieces');

        // 3. Update per_piece_price to a decimal value
        $this->putJson(route('admin.products.update', $product->id), [
            'name' => 'Blue Moscow Guppy',
            'category_id' => $this->category->id,
            'base_price' => 300,
            'per_piece_price' => 27.5,
            'stock_quantity' => 40,
            'min_order_quantity' => 1,
        ])->assertOk();

        $product->refresh();
        $this->assertSame('27.50', $product->formatted_per_piece_price);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('₹27.50 per pieces');

        // 4. Clearing per_piece_price hides the per pieces line cleanly
        $this->putJson(route('admin.products.update', $product->id), [
            'name' => 'Blue Moscow Guppy',
            'category_id' => $this->category->id,
            'base_price' => 300,
            'per_piece_price' => '',
            'stock_quantity' => 40,
            'min_order_quantity' => 1,
        ])->assertOk();

        $product->refresh();
        $this->assertNull($product->per_piece_price);
        $this->assertNull($product->formatted_per_piece_price);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('per pieces');

        File::delete(public_path($primaryPath));
    }
}
