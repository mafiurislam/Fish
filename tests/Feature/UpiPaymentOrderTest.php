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

    public function test_storefront_exposes_strict_upi_verification_modal(): void
    {
        $response = $this->get('/products/galaxy-koi-betta');
        $response->assertStatus(200);
        $response->assertSee('8101606592@axl');
        $response->assertSee('NILKUMAR DAS');
        $response->assertSee('launchDirectUpiPayment');
        $response->assertSee('do_verify_panel');
        $response->assertSee('do_not_paid_warning');
        $response->assertDontSee('do_step_2');
    }

    public function test_utr_verifier_endpoint_rejects_fake_and_accepts_valid_12_digit_utr(): void
    {
        // Too short
        $this->postJson('/customer/verify-upi-utr', ['utr' => '12345'])->assertStatus(422);

        // Dummy repeated digits
        $this->postJson('/customer/verify-upi-utr', ['utr' => '111111111111'])->assertStatus(422);

        // Dummy sequential digits
        $this->postJson('/customer/verify-upi-utr', ['utr' => '123456789012'])->assertStatus(422);

        // Valid genuine 12-digit UTR
        $this->postJson('/customer/verify-upi-utr', ['utr' => '421598763421'])
            ->assertStatus(200)
            ->assertJson(['valid' => true, 'utr' => '421598763421']);
    }

    public function test_direct_quick_order_blocks_unpaid_missing_utr_and_missing_screenshot(): void
    {
        // 1. Missing payment_confirmed, UTR, screenshot
        $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Amit Das',
            'phone' => '9876543210',
            'address' => 'Alipurduar Station Road',
        ])->assertStatus(422)->assertJsonValidationErrors(['payment_confirmed', 'payment_transaction_id', 'payment_screenshot']);

        // 2. payment_confirmed=1 but missing UTR & screenshot (simulates Back without paying!)
        $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Amit Das',
            'phone' => '9876543210',
            'address' => 'Alipurduar Station Road',
            'payment_confirmed' => '1',
        ])->assertStatus(422)->assertJsonValidationErrors(['payment_transaction_id', 'payment_screenshot']);

        // 3. Fake dummy UTR with screenshot still rejected
        $fakeShot = UploadedFile::fake()->create('receipt.png', 100, 'image/png');
        $this->post('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Amit Das',
            'phone' => '9876543210',
            'address' => 'Alipurduar Station Road',
            'payment_confirmed' => '1',
            'payment_transaction_id' => '000000000000',
            'payment_screenshot' => $fakeShot,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->assertEquals(0, Order::count());
    }

    public function test_direct_quick_order_confirms_with_valid_utr_and_screenshot_and_blocks_duplicate_utr(): void
    {
        $screenshot1 = UploadedFile::fake()->create('payment-proof-1.png', 120, 'image/png');

        $response = $this->post('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 2,
            'name' => 'Suman Roy',
            'phone' => '9830011223',
            'address' => 'College Para, Alipurduar, 736207',
            'payment_confirmed' => '1',
            'payment_app' => 'phonepe',
            'payment_transaction_id' => '421599887766',
            'payment_screenshot' => $screenshot1,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200)->assertJson([
            'success' => true,
            'total_amount' => 998.0,
            'payment_method' => 'upi',
            'payment_app' => 'phonepe',
            'payment_transaction_id' => '421599887766',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('confirmed', $order->order_status);
        $this->assertEquals('421599887766', $order->payment_transaction_id);

        // Live UTR verifier now rejects reusing the same UTR
        $this->postJson('/customer/verify-upi-utr', ['utr' => '421599887766'])->assertStatus(422);

        // Second order attempting to reuse the same UTR MUST BE BLOCKED!
        $screenshot2 = UploadedFile::fake()->create('payment-proof-2.png', 120, 'image/png');
        $dupResponse = $this->post('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Another User',
            'phone' => '9830099887',
            'address' => 'Alipurduar',
            'payment_confirmed' => '1',
            'payment_app' => 'gpay',
            'payment_transaction_id' => '421599887766',
            'payment_screenshot' => $screenshot2,
        ], ['Accept' => 'application/json']);

        $dupResponse->assertStatus(422);
        $this->assertEquals(1, Order::count());

        // Cleanup generated fake test file
        $uploadedFullPath = public_path(ltrim($order->payment_payload['screenshot_url'], '/'));
        if (is_file($uploadedFullPath)) {
            @unlink($uploadedFullPath);
        }
    }

    public function test_razorpay_cryptographic_signature_verification_for_direct_order(): void
    {
        StoreSetting::set('enable_online_payment', '1', 'payment');
        StoreSetting::set('razorpay_key_id', 'rzp_live_RealTestKey123', 'payment');
        StoreSetting::set('razorpay_key_secret', 'real_secret_key_998877', 'payment');

        // Forged signature MUST be rejected
        $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Riya Sen',
            'phone' => '9831122334',
            'address' => 'Babu Para, Alipurduar',
            'payment_confirmed' => '1',
            'razorpay_order_id' => 'order_Rzp12345',
            'razorpay_payment_id' => 'pay_Rzp67890',
            'razorpay_signature' => 'forged_invalid_signature',
        ])->assertStatus(422);

        // Genuine HMAC-SHA256 signature succeeds and marks order as PAID!
        $validSig = hash_hmac('sha256', 'order_Rzp12345|pay_Rzp67890', 'real_secret_key_998877');
        $okResp = $this->postJson('/customer/quick-order', [
            'product_id' => $this->fishProduct->id,
            'quantity' => 1,
            'name' => 'Riya Sen',
            'phone' => '9831122334',
            'address' => 'Babu Para, Alipurduar',
            'payment_confirmed' => '1',
            'razorpay_order_id' => 'order_Rzp12345',
            'razorpay_payment_id' => 'pay_Rzp67890',
            'razorpay_signature' => $validSig,
        ]);

        $okResp->assertStatus(200)->assertJson([
            'success' => true,
            'payment_method' => 'razorpay',
            'payment_status' => 'paid',
        ]);
    }

    public function test_cart_checkout_enforces_strict_utr_and_screenshot_verification(): void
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
        $page->assertSee('launchCheckoutUpi');
        $page->assertDontSee('Cash on Delivery (COD)');

        // Submitting without UTR & screenshot MUST fail
        $this->post('/checkout/process', [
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
        ])->assertSessionHasErrors(['payment_transaction_id', 'payment_screenshot']);

        // Submitting with valid unique 12-digit UTR & screenshot succeeds
        $shot = UploadedFile::fake()->create('checkout-proof.png', 110, 'image/png');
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
            'payment_transaction_id' => '519283746510',
            'payment_screenshot' => $shot,
        ]);
        $okResp->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('upi', $order->payment_method);
        $this->assertEquals('confirmed', $order->order_status);
        $this->assertEquals('519283746510', $order->payment_transaction_id);

        if (!empty($order->payment_payload['screenshot_url'])) {
            $uploadedFullPath = public_path(ltrim($order->payment_payload['screenshot_url'], '/'));
            if (is_file($uploadedFullPath)) {
                @unlink($uploadedFullPath);
            }
        }
    }
}
