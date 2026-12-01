<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminFastProductUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Aquarium Fish',
            'slug' => 'aquarium-fish',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_admin_can_preupload_media_and_create_product_instantly(): void
    {
        $this->actingAs($this->admin);

        // 1. Pre-upload primary video/image
        $primaryFile = UploadedFile::fake()->create('betta.mp4', 500, 'video/mp4');
        $uploadRes = $this->postJson(route('admin.products.media.upload'), [
            'file' => $primaryFile,
            'role' => 'primary',
            'original_name' => 'betta.mp4',
        ]);

        $uploadRes->assertOk()->assertJson([
            'success' => true,
            'is_video' => true,
        ]);

        $primaryPath = $uploadRes->json('path');
        $this->assertFileExists(public_path($primaryPath));

        // 2. Pre-upload gallery image via chunked upload (2 chunks)
        $chunk1 = UploadedFile::fake()->create('chunk1.bin', 100);
        $chunk2 = UploadedFile::fake()->create('chunk2.bin', 100);
        $uploadId = 'test_chunk_' . uniqid();

        $this->postJson(route('admin.products.media.upload'), [
            'file' => $chunk1,
            'role' => 'gallery',
            'original_name' => 'gallery-fish.jpg',
            'upload_id' => $uploadId,
            'chunk_index' => 0,
            'total_chunks' => 2,
        ])->assertOk()->assertJson(['success' => true, 'partial' => true]);

        $galRes = $this->postJson(route('admin.products.media.upload'), [
            'file' => $chunk2,
            'role' => 'gallery',
            'original_name' => 'gallery-fish.jpg',
            'upload_id' => $uploadId,
            'chunk_index' => 1,
            'total_chunks' => 2,
        ])->assertOk()->assertJson(['success' => true, 'is_video' => false]);

        $galleryPath = $galRes->json('path');
        $this->assertFileExists(public_path($galleryPath));

        // 3. Submit product form with only metadata + pre-uploaded paths (instant!)
        $storeRes = $this->postJson(route('admin.products.store'), [
            'name' => 'Halfmoon Betta',
            'base_price' => 250,
            'stock_quantity' => 20,
            'min_order_quantity' => 1,
            'uploaded_primary_path' => $primaryPath,
            'uploaded_gallery_paths' => [$galleryPath],
        ]);

        $storeRes->assertOk()->assertJson([
            'success' => true,
            'redirect' => route('admin.products.index'),
        ]);

        $product = Product::where('name', 'Halfmoon Betta')->first();
        $this->assertNotNull($product);
        $this->assertCount(2, $product->images);
        $this->assertSame($primaryPath, $product->primaryImage->image_path);

        // Cleanup generated test files
        File::delete(public_path($primaryPath));
        File::delete(public_path($galleryPath));
    }

    public function test_admin_can_update_product_instantly_with_preuploaded_media(): void
    {
        $this->actingAs($this->admin);

        $product = Product::create([
            'category_id' => Category::first()->id,
            'name' => 'Old Goldfish',
            'slug' => 'old-goldfish',
            'sku' => 'SKU-TEST1234',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 100,
            'stock_quantity' => 10,
            'min_order_quantity' => 1,
            'max_order_quantity' => 9999,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $newThumb = UploadedFile::fake()->image('oranda.jpg');
        $uploadRes = $this->postJson(route('admin.products.media.upload'), [
            'file' => $newThumb,
            'role' => 'primary',
            'original_name' => 'oranda.jpg',
        ])->assertOk();

        $newPath = $uploadRes->json('path');

        $updateRes = $this->putJson(route('admin.products.update', $product->id), [
            'name' => 'Red Cap Oranda',
            'base_price' => 180,
            'stock_quantity' => 15,
            'min_order_quantity' => 2,
            'uploaded_primary_path' => $newPath,
        ]);

        $updateRes->assertOk()->assertJson([
            'success' => true,
            'redirect' => route('admin.products.index'),
        ]);

        $product->refresh();
        $this->assertSame('Red Cap Oranda', $product->name);
        $this->assertSame($newPath, $product->primaryImage->image_path);

        File::delete(public_path($newPath));
    }

    public function test_homepage_has_no_category_section_and_shows_newest_product_first(): void
    {
        $catId = Category::first()->id;

        $older = Product::create([
            'category_id' => $catId,
            'name' => 'Older Fish Alpha',
            'slug' => 'older-fish-alpha',
            'sku' => 'SKU-OLD1111',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 100,
            'stock_quantity' => 10,
            'min_order_quantity' => 1,
            'max_order_quantity' => 9999,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $newest = Product::create([
            'category_id' => $catId,
            'name' => 'Newest Fish Omega',
            'slug' => 'newest-fish-omega',
            'sku' => 'SKU-NEW2222',
            'product_type' => 'countable',
            'base_unit' => 'piece',
            'base_price' => 200,
            'stock_quantity' => 10,
            'min_order_quantity' => 1,
            'max_order_quantity' => 9999,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertOk();
        $response->assertDontSee('Shop By Category');
        $response->assertSeeInOrder([$newest->name, $older->name]);

        $catalogRes = $this->get(route('products.index'));
        $catalogRes->assertOk();
        $catalogRes->assertSeeInOrder([$newest->name, $older->name]);
    }

    public function test_uploaded_video_and_image_products_render_on_homepage_and_open_detail_page(): void
    {
        $this->actingAs($this->admin);

        // Upload image product
        $imgFile = UploadedFile::fake()->image('fish-pic.jpg');
        $imgUpload = $this->postJson(route('admin.products.media.upload'), [
            'file' => $imgFile,
            'role' => 'primary',
            'original_name' => 'fish-pic.jpg',
        ])->assertOk();
        $imgPath = $imgUpload->json('path');

        $this->postJson(route('admin.products.store'), [
            'name' => 'Image Fish Sample',
            'base_price' => 120,
            'stock_quantity' => 15,
            'min_order_quantity' => 1,
            'uploaded_primary_path' => $imgPath,
        ])->assertOk();

        // Upload video product
        $vidFile = UploadedFile::fake()->create('fish-vid.mp4', 300, 'video/mp4');
        $vidUpload = $this->postJson(route('admin.products.media.upload'), [
            'file' => $vidFile,
            'role' => 'primary',
            'original_name' => 'fish-vid.mp4',
        ])->assertOk();
        $vidPath = $vidUpload->json('path');

        $this->postJson(route('admin.products.store'), [
            'name' => 'Video Fish Sample',
            'base_price' => 350,
            'stock_quantity' => 8,
            'min_order_quantity' => 1,
            'uploaded_primary_path' => $vidPath,
        ])->assertOk();

        $imageProduct = Product::where('name', 'Image Fish Sample')->firstOrFail();
        $videoProduct = Product::where('name', 'Video Fish Sample')->firstOrFail();

        // Both appear on homepage with video product first (newest)
        $homeRes = $this->get(route('home'));
        $homeRes->assertOk();
        $homeRes->assertSeeInOrder([$videoProduct->name, $imageProduct->name]);
        $homeRes->assertSee($vidPath);

        // Clicking each product opens its detail page properly
        $this->get(route('products.show', $imageProduct->slug))
            ->assertOk()
            ->assertSee($imageProduct->name)
            ->assertSee($imgPath);

        $this->get(route('products.show', $videoProduct->slug))
            ->assertOk()
            ->assertSee($videoProduct->name)
            ->assertSee($vidPath);

        File::delete(public_path($imgPath));
        File::delete(public_path($vidPath));
    }
}
