<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'category_id',
        'product_id',
        'is_first_order_only',
        'usage_limit',
        'per_user_limit',
        'times_used',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'is_first_order_only' => 'boolean',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Validate whether coupon is eligible for given cart/user
     */
    public function validateEligibility(float $subtotal, ?int $userId = null, ?string $guestEmail = null): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This coupon is no longer active.'];
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return ['valid' => false, 'message' => 'This coupon has not started yet.'];
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return ['valid' => false, 'message' => 'This coupon has expired.'];
        }

        if ($this->usage_limit && $this->times_used >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon usage limit has been reached.'];
        }

        if ($subtotal < (float) $this->min_order_amount) {
            return [
                'valid' => false,
                'message' => "Minimum order amount of ₹{$this->min_order_amount} required to use this coupon."
            ];
        }

        // Check first order restriction
        if ($this->is_first_order_only) {
            if ($userId) {
                $hasOrders = Order::where('user_id', $userId)
                    ->whereIn('payment_status', ['paid', 'pending'])
                    ->where('order_status', '!=', 'cancelled')
                    ->exists();
                if ($hasOrders) {
                    return ['valid' => false, 'message' => 'This coupon is valid only for your first order.'];
                }
            }
        }

        // Check per-user limit
        if ($userId) {
            $userUsage = CouponUsage::where('coupon_id', $this->id)->where('user_id', $userId)->count();
            if ($userUsage >= $this->per_user_limit) {
                return ['valid' => false, 'message' => "You have already used this coupon the maximum allowed times."];
            }
        } elseif ($guestEmail) {
            $guestUsage = CouponUsage::where('coupon_id', $this->id)->where('guest_email', $guestEmail)->count();
            if ($guestUsage >= $this->per_user_limit) {
                return ['valid' => false, 'message' => "This email has already used this coupon."];
            }
        }

        return ['valid' => true, 'message' => 'Coupon applied successfully!'];
    }

    /**
     * Compute discount amount based on type, value, and caps
     */
    public function computeDiscount(float $subtotal): float
    {
        if ($this->discount_type === 'percentage') {
            $discount = ($subtotal * (float) $this->discount_value) / 100;
            if ($this->max_discount_amount && $discount > (float) $this->max_discount_amount) {
                $discount = (float) $this->max_discount_amount;
            }
            return min($discount, $subtotal);
        }

        // Fixed amount discount
        return min((float) $this->discount_value, $subtotal);
    }
}
