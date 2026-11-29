<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_code', 'code');
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            return (float) $item->subtotal;
        });
    }

    public function getItemsCountAttribute(): int
    {
        return $this->items->count();
    }

    public function getTotalUnitsAttribute(): float
    {
        return (float) $this->items->sum('quantity');
    }

    /**
     * Get or create active cart for user or guest session
     */
    public static function current(): Cart
    {
        $hasSession = request()->hasSession();
        $sessionId = $hasSession ? request()->session()->getId() : 'test-session-' . (auth()->id() ?? 'guest');
        $userId = auth()->id();

        if ($userId) {
            $cart = static::firstOrCreate(['user_id' => $userId]);
            // Merge any existing guest session cart into user cart
            if ($hasSession) {
                $guestCart = static::where('session_id', $sessionId)->whereNull('user_id')->first();
                if ($guestCart && $guestCart->id !== $cart->id) {
                    foreach ($guestCart->items as $gItem) {
                        $existingItem = $cart->items()
                            ->where('product_id', $gItem->product_id)
                            ->where('variant_id', $gItem->variant_id)
                            ->where('weight_kg', $gItem->weight_kg)
                            ->first();

                        if ($existingItem) {
                            $existingItem->quantity += $gItem->quantity;
                            $existingItem->save();
                        } else {
                            $gItem->cart_id = $cart->id;
                            $gItem->save();
                        }
                    }
                    $guestCart->delete();
                }
            }
            return $cart->load('items.product.images', 'items.variant');
        }

        $cart = static::firstOrCreate(['session_id' => $sessionId]);
        return $cart->load('items.product.images', 'items.variant');
    }
}
