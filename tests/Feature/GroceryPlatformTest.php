<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\DeliveryPincode;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GroceryPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer1;
    protected User $customer2;
    protected Category $vegetablesCategory;
    protected Category $groceriesCategory;
    protected Product $tomatoProduct;
    protected Product $riceProduct;
    protected Product $biscuitProduct;
    protected Product $oilProduct;
    protected DeliveryPincode $pincode;
    protected DeliverySlot $deliverySlot;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Users
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@grambazar.com',
            'phone' => '9876543210',
            'password' => Hash::make('Password@123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->customer1 = User::create([
            'name' => 'Ramesh Kumar',
            'email' => 'ramesh@example.com',
            'phone' => '9811122233',
            'password' => Hash::make('Password@123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->customer2 = User::create([
            'name' => 'Pooja Verma',
            'email' => 'pooja@example.com',
            'phone' => '9822233344',
            'password' => Hash::make('Password@123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        // 2. Categories
        $this->vegetablesCategory = Category::create([
            'name' => 'Fresh Vegetables',
            'slug' => 'fresh-vegetables',
            'is_active' => true,
        ]);

        $this->groceriesCategory = Category::create([
            'name' => 'Daily Groceries',
            'slug' => 'daily-groceries',
            'is_active' => true,
        ]);

        // 3. Tomatoes (Loose weight produce: base ₹40/kg)
        $this->tomatoProduct = Product::create([
            'name' => 'Fresh Hybrid Tomatoes',
            'slug' => 'fresh-hybrid-tomatoes',
            'sku' => 'VEG-TOM-01',
            'category_id' => $this->vegetablesCategory->id,
            'product_type' => 'loose',
            'base_unit' => 'kg',
            'base_price' => 40.00,
            'compare_price' => 50.00,
            'stock_quantity' => 100,
            'is_loose_weight' => true,
            'weight_increment_kg' => 0.250,
            'in_stock' => true,
            'is_active' => true,
        ]);

        // Variants for Tomatoes: 250g, 500g, 1kg
        ProductVariant::create([
            'product_id' => $this->tomatoProduct->id,
            'name' => '250g',
            'sku' => 'VEG-TOM-01-250G',
            'unit_name' => '250g',
            'weight_kg' => 0.250,
            'price' => 10.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->tomatoProduct->id,
            'name' => '500g',
            'sku' => 'VEG-TOM-01-500G',
            'unit_name' => '500g',
            'weight_kg' => 0.500,
            'price' => 20.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->tomatoProduct->id,
            'name' => '1kg',
            'sku' => 'VEG-TOM-01-1KG',
            'unit_name' => '1kg',
            'weight_kg' => 1.000,
            'price' => 40.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        // 4. Rice: Packaged product with 5kg bag configured price
        $this->riceProduct = Product::create([
            'name' => 'Daawat Rozana Basmati Rice',
            'slug' => 'daawat-rozana-basmati-rice',
            'sku' => 'GRC-RICE-01',
            'category_id' => $this->groceriesCategory->id,
            'product_type' => 'packaged',
            'base_unit' => 'bag',
            'base_price' => 425.00,
            'stock_quantity' => 25,
            'is_loose_weight' => false,
            'in_stock' => true,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->riceProduct->id,
            'name' => '5kg Bag',
            'sku' => 'GRC-RICE-01-5KG',
            'unit_name' => '5kg Bag',
            'price' => 425.00,
            'stock_quantity' => 25,
            'is_active' => true,
        ]);

        // 5. Biscuits: 1 Packet and 5 Packets variant pricing
        $this->biscuitProduct = Product::create([
            'name' => 'Parle-G Original Gluco Biscuits',
            'slug' => 'parle-g-biscuits',
            'sku' => 'SNK-BIS-01',
            'category_id' => $this->groceriesCategory->id,
            'product_type' => 'packaged',
            'base_unit' => 'packet',
            'base_price' => 10.00,
            'stock_quantity' => 150,
            'is_loose_weight' => false,
            'in_stock' => true,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->biscuitProduct->id,
            'name' => '1 Packet (100g)',
            'sku' => 'SNK-BIS-01-1PKT',
            'unit_name' => '1 Packet',
            'price' => 10.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->biscuitProduct->id,
            'name' => '5 Packets Value Bundle',
            'sku' => 'SNK-BIS-01-5PKT',
            'unit_name' => '5 Packets Pack',
            'price' => 45.00,
            'compare_price' => 50.00,
            'stock_quantity' => 50,
            'is_active' => true,
        ]);

        // 6. Cooking Oil: 1L Bottle and 2L Bottle variant pricing
        $this->oilProduct = Product::create([
            'name' => 'Fortune Sunlite Refined Sunflower Oil',
            'slug' => 'fortune-sunflower-oil',
            'sku' => 'OIL-SUN-01',
            'category_id' => $this->groceriesCategory->id,
            'product_type' => 'packaged',
            'base_unit' => 'bottle',
            'base_price' => 145.00,
            'stock_quantity' => 40,
            'is_loose_weight' => false,
            'in_stock' => true,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->oilProduct->id,
            'name' => '1L Bottle',
            'sku' => 'OIL-SUN-01-1L',
            'unit_name' => '1L Bottle',
            'price' => 145.00,
            'stock_quantity' => 30,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $this->oilProduct->id,
            'name' => '2L Bottle',
            'sku' => 'OIL-SUN-01-2L',
            'unit_name' => '2L Bottle',
            'price' => 280.00,
            'compare_price' => 300.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        // 7. Delivery Pincode & Slot
        $this->pincode = DeliveryPincode::create([
            'pincode' => '400001',
            'area_name' => 'Fort',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'delivery_charge' => 40.00,
            'min_order_amount' => 199.00,
            'free_delivery_threshold' => 499.00,
            'estimated_delivery_hours' => 2,
            'is_active' => true,
        ]);

        $this->deliverySlot = DeliverySlot::create([
            'slot_name' => 'Morning Fresh (07:00 AM - 10:00 AM)',
            'start_time' => '07:00',
            'end_time' => '10:00',
            'max_orders' => 50,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    /**
     * Test Customer Authentication
     */
    public function test_customer_can_register_login_and_logout(): void
    {
        $regResponse = $this->post('/register', [
            'name' => 'Sunil Shetty',
            'email' => 'sunil@example.com',
            'phone' => '9988776655',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ]);

        $regResponse->assertRedirect(route('account.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'sunil@example.com', 'role' => 'customer']);

        // Logout
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        // Login
        $loginResponse = $this->post('/login', [
            'email' => 'sunil@example.com',
            'password' => 'Secret@123',
        ]);
        $loginResponse->assertRedirect(route('account.dashboard'));
        $this->assertAuthenticated();
    }

    /**
     * Test Tomatoes loose weight pricing:
     * Tomatoes: ₹40/kg base price.
     * 500g costs ₹20.
     * 250g costs ₹10.
     * 1kg costs ₹40.
     */
    public function test_tomatoes_gram_to_kilogram_loose_weight_calculations(): void
    {
        $var250g = $this->tomatoProduct->variants()->where('name', '250g')->first();
        $var500g = $this->tomatoProduct->variants()->where('name', '500g')->first();
        $var1kg = $this->tomatoProduct->variants()->where('name', '1kg')->first();

        // Calculate using Product model method
        $price250g = $this->tomatoProduct->calculatePriceForWeight(0.250);
        $price500g = $this->tomatoProduct->calculatePriceForWeight(0.500);
        $price1kg = $this->tomatoProduct->calculatePriceForWeight(1.000);

        $this->assertEquals(10.00, $price250g);
        $this->assertEquals(20.00, $price500g);
        $this->assertEquals(40.00, $price1kg);

        // Also check variant stored price
        $this->assertEquals(10.00, (float)$var250g->price);
        $this->assertEquals(20.00, (float)$var500g->price);
        $this->assertEquals(40.00, (float)$var1kg->price);
    }

    /**
     * Test Packaged goods variant pricing:
     * - Rice 5kg bag has its own configured price (₹425)
     * - Biscuits: 1 packet (₹10) and 5 packets (₹45)
     * - Oil: 1L bottle (₹145) and 2L bottle (₹280)
     */
    public function test_packaged_goods_variant_pricing(): void
    {
        // Rice
        $riceVar = $this->riceProduct->variants()->where('name', '5kg Bag')->first();
        $this->assertEquals(425.00, (float)$riceVar->price);

        // Biscuits
        $bisc1 = $this->biscuitProduct->variants()->where('name', '1 Packet (100g)')->first();
        $bisc5 = $this->biscuitProduct->variants()->where('name', '5 Packets Value Bundle')->first();
        $this->assertEquals(10.00, (float)$bisc1->price);
        $this->assertEquals(45.00, (float)$bisc5->price);

        // Oil
        $oil1L = $this->oilProduct->variants()->where('name', '1L Bottle')->first();
        $oil2L = $this->oilProduct->variants()->where('name', '2L Bottle')->first();
        $this->assertEquals(145.00, (float)$oil1L->price);
        $this->assertEquals(280.00, (float)$oil2L->price);
    }

    /**
     * Test cart operations and server-side calculation:
     * Manipulated browser price does NOT change server calculation.
     */
    public function test_cart_operations_and_server_price_integrity(): void
    {
        $this->actingAs($this->customer1);

        $var500g = $this->tomatoProduct->variants()->where('name', '500g')->first();

        // Customer attempts to tamper with price in request payload (e.g. sending malicious price ₹1)
        $response = $this->postJson(route('cart.add'), [
            'product_id' => $this->tomatoProduct->id,
            'variant_id' => $var500g->id,
            'quantity' => 2,
            'price' => 1.00, // Tampered price
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Retrieve cart and check server recalculated total
        $cartService = app(CartService::class);
        $cartData = $cartService->getCart();

        // 2 units of 500g tomatoes @ ₹20 each = ₹40.00 (NOT ₹2.00)
        $this->assertEquals(40.00, $cartData['subtotal']);
        $this->assertEquals(1, $cartData['items_count']);
        $this->assertEquals(2, $cartData['total_units']);
    }

    /**
     * Test out of stock variants cannot be ordered
     */
    public function test_out_of_stock_variant_cannot_be_ordered(): void
    {
        $this->actingAs($this->customer1);

        // Create an out of stock variant
        $outOfStockProduct = Product::create([
            'name' => 'Imported Kiwi Box',
            'slug' => 'imported-kiwi-box',
            'sku' => 'FRU-KIWI-01',
            'category_id' => $this->vegetablesCategory->id,
            'product_type' => 'packaged',
            'base_unit' => 'box',
            'base_price' => 120.00,
            'stock_quantity' => 0,
            'in_stock' => false,
            'manage_stock' => true,
            'is_active' => true,
        ]);

        $response = $this->postJson(route('cart.add'), [
            'product_id' => $outOfStockProduct->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
    }

    /**
     * Test Coupon validation & minimum order rules
     */
    public function test_coupon_validation_and_discount_calculation(): void
    {
        $coupon = Coupon::create([
            'code' => 'FRESH10',
            'title' => '10% Off on Orders above ₹200',
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
            'min_order_amount' => 200.00,
            'max_discount_amount' => 50.00,
            'per_user_limit' => 1,
            'is_active' => true,
        ]);

        // Below minimum order: ₹100
        $checkBelow = $coupon->validateEligibility(100.00);
        $this->assertFalse($checkBelow['valid']);
        $this->assertStringContainsString('Minimum order', $checkBelow['message']);

        // Eligible order: ₹300 -> 10% of ₹300 = ₹30
        $checkEligible = $coupon->validateEligibility(300.00);
        $this->assertTrue($checkEligible['valid']);
        $this->assertEquals(30.00, $coupon->computeDiscount(300.00));

        // High order exceeding cap: ₹800 -> 10% of 800 = ₹80, capped at max ₹50
        $this->assertEquals(50.00, $coupon->computeDiscount(800.00));
    }

    /**
     * Test Checkout calculation:
     * - Subtotal calculation
     * - Delivery fee: Free when order >= free_delivery_threshold (₹499), otherwise ₹40
     * - Stock reservation via DB transaction
     */
    public function test_checkout_calculations_and_stock_locking(): void
    {
        $this->actingAs($this->customer1);

        $oilVariant = $this->oilProduct->variants()->where('name', '2L Bottle')->first();
        $initialStock = $oilVariant->stock_quantity; // 10

        // Add 2 bottles of 2L Oil @ ₹280 = ₹560 (Exceeds free delivery threshold ₹499)
        $cartService = app(CartService::class);
        $cartService->addItem($this->oilProduct->id, $oilVariant->id, null, 2);

        $checkoutService = app(CheckoutService::class);

        $orderData = [
            'customer_name' => 'Ramesh Kumar',
            'customer_email' => 'ramesh@example.com',
            'customer_phone' => '9811122233',
            'recipient_name' => 'Ramesh Kumar',
            'delivery_phone' => '9811122233',
            'address_line1' => 'Flat 402, Sea Green Apts',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'delivery_date' => now()->addDay()->toDateString(),
            'delivery_slot' => 'Morning Fresh (07:00 AM - 10:00 AM)',
            'payment_method' => 'cod',
        ];

        $result = $checkoutService->placeOrder($orderData, $this->customer1->id);
        $this->assertTrue($result['success']);
        $order = $result['order'];

        $this->assertNotNull($order);
        $this->assertEquals(560.00, (float)$order->subtotal);
        $this->assertEquals(0.00, (float)$order->delivery_fee); // Free delivery applied
        $this->assertEquals(28.00, (float)$order->tax_amount); // 5% GST
        $this->assertEquals(588.00, (float)$order->total_amount);

        // Verify stock was deducted safely
        $oilVariant->refresh();
        $this->assertEquals($initialStock - 2, $oilVariant->stock_quantity);

        // Verify order item snapshot
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'Fortune Sunlite Refined Sunflower Oil',
            'quantity' => 2,
            'unit_price' => 280.00,
            'total_price' => 560.00,
        ]);
    }

    /**
     * Test Order Status Transitions and Cancellation Restock
     */
    public function test_order_status_transitions_and_cancellation_restock(): void
    {
        $oilVariant = $this->oilProduct->variants()->where('name', '1L Bottle')->first();
        $initialStock = $oilVariant->stock_quantity;

        // Create an order
        $order = Order::create([
            'order_number' => 'ORD-TEST-1234',
            'user_id' => $this->customer1->id,
            'customer_name' => 'Ramesh Kumar',
            'customer_email' => 'ramesh@example.com',
            'customer_phone' => '9811122233',
            'address_line1' => 'Test Address',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'delivery_date' => now()->toDateString(),
            'subtotal' => 145.00,
            'total_amount' => 185.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->oilProduct->id,
            'variant_id' => $oilVariant->id,
            'product_name' => $this->oilProduct->name,
            'unit_name' => $oilVariant->unit_name,
            'unit_price' => 145.00,
            'quantity' => 1,
            'total_price' => 145.00,
        ]);

        // 1. Valid Transition: pending -> confirmed
        $this->assertTrue($order->canTransitionTo('confirmed'));
        $order->transitionTo('confirmed', 'Order verified', $this->admin->id);
        $this->assertEquals('confirmed', $order->order_status);

        // 2. Disallowed Transition: confirmed -> delivered directly
        $this->assertFalse($order->canTransitionTo('delivered'));

        // 3. Admin updates status to cancelled via controller, restocking product
        $this->actingAs($this->admin);
        $this->post(route('admin.orders.status', $order), [
            'order_status' => 'cancelled',
            'comment' => 'Customer requested cancellation',
        ]);

        $order->refresh();
        $this->assertEquals('cancelled', $order->order_status);

        // Stock was incremented back
        $oilVariant->refresh();
        $this->assertEquals($initialStock + 1, $oilVariant->stock_quantity);
    }

    /**
     * Test Customer Order Privacy:
     * Customer 2 CANNOT access Customer 1's order details or invoice.
     */
    public function test_customer_cannot_access_another_customers_order(): void
    {
        $order1 = Order::create([
            'order_number' => 'ORD-RAMESH-001',
            'user_id' => $this->customer1->id,
            'customer_name' => 'Ramesh Kumar',
            'customer_email' => 'ramesh@example.com',
            'customer_phone' => '9811122233',
            'address_line1' => 'Private Road 1',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'subtotal' => 200.00,
            'total_amount' => 240.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        // Customer 2 tries to view Customer 1's order
        $this->actingAs($this->customer2);
        $response = $this->get(route('account.orders.show', $order1->order_number));
        $response->assertStatus(403);

        // Customer 2 tries to download Customer 1's invoice
        $invResponse = $this->get(route('account.orders.invoice', $order1->order_number));
        $invResponse->assertStatus(403);

        // Customer 1 CAN access their own order
        $this->actingAs($this->customer1);
        $ownResponse = $this->get(route('account.orders.show', $order1->order_number));
        $ownResponse->assertStatus(200);
    }

    /**
     * Test Admin Authorization Protection:
     * Non-admin cannot access admin panel.
     */
    public function test_admin_routes_are_protected_against_regular_customers(): void
    {
        // Unauthenticated guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        // Authenticated customer gets 403 Forbidden
        $this->actingAs($this->customer1);
        $this->get(route('admin.dashboard'))->assertStatus(403);

        // Admin gets 200 OK
        $this->actingAs($this->admin);
        $this->get(route('admin.dashboard'))->assertStatus(200);
        $this->get(route('admin.products.index'))->assertStatus(200);
        $this->get(route('admin.orders.index'))->assertStatus(200);
    }

    /**
     * Test Failed Online Payment handling:
     * A failed transaction does NOT create a paid order.
     */
    public function test_failed_payment_does_not_mark_order_as_paid(): void
    {
        $order = Order::create([
            'order_number' => 'ORD-PAY-FAIL',
            'user_id' => $this->customer1->id,
            'customer_name' => 'Ramesh Kumar',
            'customer_email' => 'ramesh@example.com',
            'customer_phone' => '9811122233',
            'address_line1' => 'Test Street',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'subtotal' => 100.00,
            'total_amount' => 140.00,
            'payment_method' => 'online',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        $this->actingAs($this->admin);
        $this->post(route('admin.orders.payment-status', $order), [
            'payment_status' => 'failed',
            'transaction_id' => 'TXN-FAILED-99',
        ]);

        $order->refresh();
        $this->assertEquals('failed', $order->payment_status);
        $this->assertNotEquals('paid', $order->payment_status);
    }
}
