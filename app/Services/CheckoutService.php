<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\InventoryLog;
use App\Models\ActivityLog;
use App\Models\DeliveryPincode;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Process and place customer order
     */
    public function placeOrder(array $data, ?int $userId = null): array
    {
        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return ['success' => false, 'message' => 'Your cart is empty.'];
        }

        // Validate Pincode
        $pincode = trim($data['pincode'] ?? '');
        $serviceableArea = DeliveryPincode::where('pincode', $pincode)->where('is_active', true)->first();
        if (!$serviceableArea) {
            return ['success' => false, 'message' => "Sorry, we do not deliver to PIN code {$pincode} yet."];
        }

        // Calculate summary using pincode delivery rate if set
        $summary = $this->cartService->getSummary($serviceableArea->delivery_charge);

        if ($summary['subtotal'] < 100.00 || !$summary['is_min_order_met']) {
            return [
                'success' => false,
                'message' => 'Minimum purchase amount is ₹100. Please add more products to your cart to continue.'
            ];
        }

        // Execute inside DB transaction
        return DB::transaction(function () use ($data, $userId, $cart, $summary, $serviceableArea) {
            // 1. Re-validate stock for all items with locks
            foreach ($cart->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (!$product || !$product->is_active) {
                    throw new Exception("Product '{$item->product->name}' is currently unavailable.");
                }

                if (!$product->hasStock((float) $item->quantity, $item->variant_id, $item->weight_kg)) {
                    throw new Exception("Insufficient stock for '{$item->display_name}'. Please update your cart.");
                }
            }

            // 2. Generate unique order number
            $orderNumber = Order::generateOrderNumber();
            $paymentMethod = $data['payment_method'] ?? 'upi';
            $paymentStatus = in_array($paymentMethod, ['razorpay', 'online_simulated']) ? 'paid' : 'pending';
            $paymentPayload = $data['payment_payload'] ?? null;
            if (is_array($paymentPayload)) {
                $paymentPayload['amount_locked'] = (float) $summary['total_amount'];
            }

            // 3. Create Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'recipient_name' => $data['recipient_name'] ?? $data['customer_name'],
                'delivery_phone' => $data['delivery_phone'] ?? $data['customer_phone'],
                'address_line1' => $data['address_line1'],
                'address_line2' => $data['address_line2'] ?? null,
                'landmark' => $data['landmark'] ?? null,
                'city' => $data['city'] ?? $serviceableArea->city,
                'state' => $data['state'] ?? $serviceableArea->state,
                'pincode' => $serviceableArea->pincode,
                'address_type' => $data['address_type'] ?? 'home',
                'delivery_date' => $data['delivery_date'] ?? now()->toDateString(),
                'delivery_slot' => $data['delivery_slot'] ?? 'Early Morning (06:30 AM - 09:30 AM)',
                'delivery_notes' => $data['delivery_notes'] ?? null,
                'subtotal' => $summary['subtotal'],
                'delivery_fee' => $summary['delivery_fee'],
                'tax_amount' => $summary['tax_amount'],
                'discount_amount' => $summary['discount_amount'],
                'coupon_code' => $summary['coupon_code'],
                'total_amount' => $summary['total_amount'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'payment_transaction_id' => $data['payment_transaction_id'] ?? ($paymentStatus === 'paid' ? 'TXN-' . strtoupper(uniqid()) : null),
                'payment_payload' => $paymentPayload,
                'order_status' => 'confirmed',
            ]);

            // 4. Create Order Items Snapshot & Deduct Stock
            foreach ($cart->items as $item) {
                $product = Product::find($item->product_id);
                $variant = $item->variant_id ? ProductVariant::find($item->variant_id) : null;

                $unitLabel = $variant ? $variant->unit_label : ($item->weight_kg ? ($item->weight_kg >= 1 ? $item->weight_kg . ' kg' : ($item->weight_kg * 1000) . ' g') : $product->base_unit);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_name' => $variant?->name,
                    'unit_label' => $unitLabel,
                    'product_type' => $product->product_type,
                    'image_url' => $product->main_image_url,
                    'quantity' => $item->quantity,
                    'weight_kg' => $item->weight_kg,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->subtotal,
                ]);

                // Stock deduction
                if ($product->manage_stock) {
                    $deductQty = $product->is_loose_weight && $item->weight_kg ? ($item->weight_kg * $item->quantity) : $item->quantity;
                    $product->decrement('stock_quantity', $deductQty);

                    if ($variant) {
                        $variant->decrement('stock_quantity', $item->quantity);
                    }

                    // Log inventory reduction
                    InventoryLog::create([
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'user_id' => $userId,
                        'type' => 'order_deduction',
                        'quantity_change' => -$deductQty,
                        'stock_after' => $product->fresh()->stock_quantity,
                        'reference_type' => 'order',
                        'reference_id' => $order->order_number,
                        'reason' => "Deducted for Order #{$order->order_number}",
                    ]);
                }
            }

            // 5. Record Coupon Usage if coupon applied
            if ($summary['applied_coupon']) {
                $coupon = $summary['applied_coupon'];
                $coupon->increment('times_used');
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $userId,
                    'guest_email' => $data['customer_email'],
                    'order_id' => $order->id,
                    'discount_amount' => $summary['discount_amount'],
                ]);
            }

            // 6. Record Initial Order Status History
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'confirmed',
                'comment' => "Order placed via " . strtoupper($paymentMethod) . ". Payment: " . strtoupper($paymentStatus),
                'changed_by_user_id' => $userId,
            ]);

            // 7. Activity Log
            ActivityLog::record('order_placed', $order, "Order #{$order->order_number} placed by {$order->customer_name}");

            // 8. Clear Cart
            $cart->items()->delete();
            $cart->coupon_code = null;
            $cart->save();

            return [
                'success' => true,
                'message' => 'Order placed successfully!',
                'order' => $order,
            ];
        });
    }
}
