<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryPincode;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\CartService;
use App\Support\UpiConfig;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UpiPaymentOrderTest extends TestCase
{
    use RefreshDatabase;

    protected Product $fishProduct;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::firstOrCreate(
            ['slug' => 'aquatic-fish'],
            ['name' => 'Aquatic Fish', 'is_active' => true]
        );

        $this->fishProduct = Product::create([
            'name' => 'Galaxy Koi Betta',
            'slug' => 'galaxy-koi-betta',
            'sku' => 'BETTA-GK-01',
            'category_id' => $category->id,
            'product_type' => 'packaged',
            'base_unit' => 'fish',
            'base_price' => 499.00,
            'stock_quantity' => 25,
            'min_order_quantity' => 1,
            'max_order_quantity' => 10,
            'in_stock' => true,
            'is_active' => true,
        ]);
    }

    public function test_upi_config_defaults_to_official_phonepe_scanner_details(): void
    {
        $this->assertEquals('8101606592@axl', UpiConfig::upiId());
        $this->assertEquals('NILKUMAR DAS', UpiConfig::payeeName());

        $uri = UpiConfig::buildUri(499.00, 'Galaxy Koi Betta x1');
        $this->assertStringStartsWith('upi://pay?', $uri);
        $this->assertStringContainsString('pa=8101606592@axl', $uri);
        $this->assertStringContainsString('pn=NILKUMAR%20DAS', $uri);
        $this->assertStringContainsString('am=499.00', $uri);
        $this->assertStringContainsString('cu=INR', $uri);
    }

    public function test_storefront_and_product_page_expose_upi_scanner_modal(): void
    {
        $response = $this->get('/products/galaxy-koi-betta');
        $response->assertStatus(200);
        $response->assertSee('8101606592@axl');
        $response->assertSee('NILKUMAR DAS');
        $response->assertSee('launchDirectUpiPayment');
        $response->assertDontSee('do_step_2');
        $response->assertSee('upi-qr.js');
    }

    public function test_direct_quick_order_blocks_submission_without_payment_confirmation(): void
    {
        $response = $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 2,
            'name' => 'Amit Das',
            'phone' => '9876543210',
            'address' => 'Alipurduar Station Road, 736207',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['payment_confirmed']);
        $this->assertEquals(0, Order::count());
    }

    public function test_direct_quick_order_confirms_with_exact_price_upi_payment_and_optional_proof(): void
    {
        $screenshot = UploadedFile::fake()->create('payment-proof.png', 100, 'image/png');

        $response = $this->post('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 2,
            'name' => 'Suman Roy',
            'phone' => '9830011223',
            'address' => 'College Para, Alipurduar, 736207',
            'payment_confirmed' => '1',
            'payment_app' => 'phonepe',
            'payment_transaction_id' => '421599887766',
            'payment_screenshot' => $screenshot,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'total_amount' => 998.0,
            'payment_method' => 'upi',
            'payment_app' => 'phonepe',
            'payment_transaction_id' => '421599887766',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('upi', $order->payment_method);
        $this->assertEquals('confirmed', $order->order_status);
        $this->assertEquals(998.00, (float) $order->total_amount);
        $this->assertEquals('421599887766', $order->payment_transaction_id);
        $this->assertIsArray($order->payment_payload);
        $this->assertEquals('8101606592@axl', $order->payment_payload['upi_id']);
        $this->assertEquals('phonepe', $order->payment_payload['upi_app']);
        $this->assertNotEmpty($order->payment_payload['screenshot_url']);

        // Cleanup generated fake test file in public/uploads/payments
        $uploadedFullPath = public_path(ltrim($order->payment_payload['screenshot_url'], '/'));
        if (is_file($uploadedFullPath)) {
            @unlink($uploadedFullPath);
        }
    }

    public function test_direct_quick_order_succeeds_without_optional_screenshot_or_utr(): void
    {
        $response = $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Riya Sen',
            'phone' => '9831122334',
            'address' => 'Babu Para, Alipurduar',
            'payment_confirmed' => '1',
            'payment_app' => 'gpay',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'total_amount' => 499.0,
            'payment_method' => 'upi',
            'payment_app' => 'gpay',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('confirmed', $order->order_status);
        $this->assertNull($order->payment_transaction_id);
    }

    public function test_cart_checkout_renders_only_upi_and_requires_payment_confirmation(): void
    {
        $user = User::create([
            'name' => 'Priya Pal',
            'email' => 'priya@example.com',
            'phone' => '9832233445',
            'role' => 'customer',
            'password' => Hash::make('Secret@123'),
            'is_active' => true,
        ]);

        DeliveryPincode::create([
            'pincode' => '560001',
            'area_name' => 'Central',
            'city' => 'Bangalore',
            'state' => 'Karnataka',
            'delivery_charge' => 40.00,
            'min_order_amount' => 100.00,
            'free_delivery_threshold' => 799.00,
            'estimated_delivery_hours' => 4,
            'is_active' => true,
        ]);

        DeliverySlot::create([
            'slot_name' => 'Morning Express',
            'start_time' => '08:00',
            'end_time' => '11:00',
            'max_orders' => 20,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user);
        app(CartService::class)->addItem($this->fishProduct->id, null, null, 1);

        $page = $this->get('/checkout');
        $page->assertStatus(200);
        $page->assertSee('8101606592@axl');
        $page->assertSee('NILKUMAR DAS');
        $page->assertSee('launchCheckoutUpi');
        $page->assertDontSee('Cash on Delivery (COD)');

        // Missing payment_confirmed should fail validation
        $failResp = $this->post('/checkout/process', [
            'customer_name' => 'Priya Pal',
            'customer_email' => 'priya@example.com',
            'customer_phone' => '9832233445',
            'address_line1' => '12 Main Street',
            'city' => 'Bangalore',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'delivery_date' => now()->toDateString(),
            'delivery_slot' => 'Morning Express',
            'payment_method' => 'upi',
        ]);
        $failResp->assertSessionHasErrors('payment_confirmed');

        // With payment_confirmed=1 should succeed
        $okResp = $this->post('/checkout/process', [
            'customer_name' => 'Priya Pal',
            'customer_email' => 'priya@example.com',
            'customer_phone' => '9832233445',
            'address_line1' => '12 Main Street',
            'city' => 'Bangalore',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'delivery_date' => now()->toDateString(),
            'delivery_slot' => 'Morning Express',
            'payment_method' => 'upi',
            'payment_confirmed' => '1',
            'payment_app' => 'paytm',
            'payment_transaction_id' => '998877665544',
        ]);
        $okResp->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('upi', $order->payment_method);
        $this->assertEquals('confirmed', $order->order_status);
        $this->assertEquals('998877665544', $order->payment_transaction_id);
        $this->assertEquals('paytm', $order->payment_payload['upi_app']);
    }
}
