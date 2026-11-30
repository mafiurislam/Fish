<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\StoreSetting;

class CartService
{
    protected Cart $cart;

    public function __construct(?Cart $cart = null)
    {
        $this->cart = $cart ?? Cart::current();
    }

    public function getCart(): Cart
    {
        return $this->cart->load('items.product.images', 'items.variant');
    }

    /**
     * Add an item to the cart with server-side pricing and stock validation
     */
    public function addItem(int $productId, ?int $variantId = null, ?float $weightKg = null, float $quantity = 1): array
    {
        $product = Product::with('variants', 'images')->find($productId);
        if (!$product || !$product->is_active) {
            return ['success' => false, 'message' => 'Product is not available.'];
        }

        $minOrder = (float) max(1, $product->min_order_quantity ?? 1);
        $maxOrder = (float) max($minOrder, $product->max_order_quantity ?? 20);

        if ($quantity < $minOrder) {
            $quantity = $minOrder;
        }
        if ($quantity > $maxOrder) {
            return ['success' => false, 'message' => "সর্বোচ্চ {$maxOrder} টি অর্ডার করা যাবে (Maximum order limit is {$maxOrder})."];
        }

        // Validate stock
        if (!$product->hasStock($quantity, $variantId, $weightKg)) {
            return ['success' => false, 'message' => 'Sorry, requested quantity exceeds available stock.'];
        }

        // Server-side price calculation
        $unitPrice = $product->calculateUnitPrice($variantId, $weightKg);

        // Find existing item in cart
        $existing = $this->cart->items()
            ->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->where('weight_kg', $weightKg)
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + $quantity;
            if ($newQty > $maxOrder) {
                return ['success' => false, 'message' => "সর্বোচ্চ {$maxOrder} টি অর্ডার করা যাবে (Maximum order limit is {$maxOrder})."];
            }
            if (!$product->hasStock($newQty, $variantId, $weightKg)) {
                return ['success' => false, 'message' => 'Cannot add more. Exceeds available stock.'];
            }
            $existing->quantity = $newQty;
            $existing->unit_price = $unitPrice; // refresh price
            $existing->save();
        } else {
            $this->cart->items()->create([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'weight_kg' => $weightKg,
                'unit_price' => $unitPrice,
            ]);
        }

        return [
            'success' => true,
            'message' => "Added {$product->name} to cart!",
            'summary' => $this->getSummary(),
        ];
    }

    public function updateQuantity(int $cartItemId, float $quantity): array
    {
        $item = $this->cart->items()->with('product', 'variant')->find($cartItemId);
        if (!$item) {
            return ['success' => false, 'message' => 'Cart item not found.'];
        }

        if ($quantity <= 0) {
            $item->delete();
            return ['success' => true, 'message' => 'Item removed from cart.', 'summary' => $this->getSummary()];
        }

        $minOrder = (float) max(1, $item->product->min_order_quantity ?? 1);
        $maxOrder = (float) max($minOrder, $item->product->max_order_quantity ?? 20);

        if ($quantity < $minOrder) {
            return ['success' => false, 'message' => "সর্বনিম্ন {$minOrder} টি অর্ডার করতে হবে (Minimum order quantity is {$minOrder})."];
        }
        if ($quantity > $maxOrder) {
            return ['success' => false, 'message' => "সর্বোচ্চ {$maxOrder} টি অর্ডার করা যাবে (Maximum order quantity is {$maxOrder})."];
        }

        if (!$item->product->hasStock($quantity, $item->variant_id, $item->weight_kg)) {
            return ['success' => false, 'message' => 'Selected quantity exceeds available stock.'];
        }

        $item->quantity = $quantity;
        // Refresh unit price from server
        $item->unit_price = $item->product->calculateUnitPrice($item->variant_id, $item->weight_kg);
        $item->save();

        return ['success' => true, 'message' => 'Cart updated.', 'summary' => $this->getSummary()];
    }

    public function removeItem(int $cartItemId): array
    {
        $item = $this->cart->items()->find($cartItemId);
        if ($item) {
            $item->delete();
        }
        return ['success' => true, 'message' => 'Item removed from cart.', 'summary' => $this->getSummary()];
    }

    public function applyCoupon(string $code): array
    {
        $cleanCode = strtoupper(trim($code));
        $coupon = Coupon::where('code', $cleanCode)->where('is_active', true)->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code.'];
        }

        $subtotal = $this->cart->subtotal;
        $validation = $coupon->validateEligibility($subtotal, auth()->id());
        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }

        $this->cart->coupon_code = $coupon->code;
        $this->cart->save();

        return [
            'success' => true,
            'message' => "Coupon '{$coupon->code}' applied successfully!",
            'summary' => $this->getSummary(),
        ];
    }

    public function removeCoupon(): array
    {
        $this->cart->coupon_code = null;
        $this->cart->save();

        return ['success' => true, 'message' => 'Coupon removed.', 'summary' => $this->getSummary()];
    }

    /**
     * Compute full cart financial breakdown with thresholds, taxes, and savings
     */
    public function getSummary(?float $customDeliveryFee = null): array
    {
        $cart = $this->getCart();
        $subtotal = $cart->subtotal;
        
        $freeDeliveryThreshold = (float) StoreSetting::get('free_delivery_threshold', 499);
        $defaultDeliveryFee = (float) StoreSetting::get('default_delivery_fee', 40);
        $taxPercentage = (float) StoreSetting::get('tax_percentage', 5);
        $minOrderAmount = (float) StoreSetting::get('min_order_amount', 100);

        // Discount computation
        $discountAmount = 0.0;
        $appliedCoupon = null;
        if ($cart->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->where('is_active', true)->first();
            if ($coupon) {
                $validation = $coupon->validateEligibility($subtotal, auth()->id());
                if ($validation['valid']) {
                    $discountAmount = $coupon->computeDiscount($subtotal);
                    $appliedCoupon = $coupon;
                } else {
                    // Auto-remove ineligible coupon if cart value dropped
                    $cart->coupon_code = null;
                    $cart->save();
                }
            }
        }

        // Delivery fee calculation
        if ($subtotal <= 0) {
            $deliveryFee = 0.0;
            $freeDeliveryRemaining = $freeDeliveryThreshold;
            $freeDeliveryProgress = 0;
        } elseif ($subtotal >= $freeDeliveryThreshold) {
            $deliveryFee = 0.0;
            $freeDeliveryRemaining = 0.0;
            $freeDeliveryProgress = 100;
        } else {
            $deliveryFee = $customDeliveryFee ?? $defaultDeliveryFee;
            $freeDeliveryRemaining = round($freeDeliveryThreshold - $subtotal, 2);
            $freeDeliveryProgress = min(100, round(($subtotal / $freeDeliveryThreshold) * 100));
        }

        // Tax calculation on net amount
        $taxable = max(0, $subtotal - $discountAmount);
        $taxAmount = round(($taxable * $taxPercentage) / 100, 2);

        // Final total
        $totalAmount = max(0, round($subtotal - $discountAmount + $deliveryFee + $taxAmount, 2));

        return [
            'items_count' => $cart->items_count,
            'total_units' => $cart->total_units,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'coupon_code' => $cart->coupon_code,
            'applied_coupon' => $appliedCoupon,
            'delivery_fee' => $deliveryFee,
            'free_delivery_threshold' => $freeDeliveryThreshold,
            'free_delivery_remaining' => $freeDeliveryRemaining,
            'free_delivery_progress' => $freeDeliveryProgress,
            'tax_amount' => $taxAmount,
            'tax_percentage' => $taxPercentage,
            'min_order_amount' => $minOrderAmount,
            'is_min_order_met' => ($subtotal >= 100.0 && $subtotal >= $minOrderAmount),
            'total_amount' => $totalAmount,
            'items' => $cart->items,
        ];
    }
}
