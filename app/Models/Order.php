<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'recipient_name',
        'delivery_phone',
        'address_line1',
        'address_line2',
        'landmark',
        'city',
        'state',
        'pincode',
        'address_type',
        'delivery_date',
        'delivery_slot',
        'delivery_notes',
        'subtotal',
        'delivery_fee',
        'tax_amount',
        'discount_amount',
        'coupon_code',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_transaction_id',
        'payment_payload',
        'order_status',
        'cancellation_reason',
        'cancelled_at',
        'refund_amount',
        'refund_status',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'payment_payload' => 'array',
        'cancelled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->recipient_name)) {
                $order->recipient_name = $order->customer_name;
            }
            if (empty($order->delivery_phone)) {
                $order->delivery_phone = $order->customer_phone;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function couponUsage()
    {
        return $this->hasOne(CouponUsage::class);
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'GB-' . date('Y');
        $random = strtoupper(substr(uniqid(), -5));
        $count = static::whereYear('created_at', date('Y'))->count() + 1;
        return sprintf('%s-%05d-%s', $prefix, $count, $random);
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this->order_status, ['pending', 'confirmed']);
    }

    public static function allowedTransitions(): array
    {
        return [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['processing', 'cancelled'],
            'processing' => ['packed', 'cancelled'],
            'packed' => ['ready_for_dispatch', 'cancelled'],
            'ready_for_dispatch' => ['out_for_delivery', 'cancelled'],
            'out_for_delivery' => ['delivered', 'cancelled'],
            'delivered' => ['refund_pending'],
            'cancelled' => ['refund_pending', 'refunded'],
            'refund_pending' => ['refunded'],
            'refunded' => [],
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = static::allowedTransitions()[$this->order_status] ?? [];
        return in_array($newStatus, $allowed);
    }

    public function transitionTo(string $newStatus, ?string $comment = null, ?int $changedBy = null): bool
    {
        if (!$this->canTransitionTo($newStatus) && $newStatus !== $this->order_status) {
            return false;
        }

        $this->order_status = $newStatus;
        if ($newStatus === 'delivered' && $this->payment_method === 'cod') {
            $this->payment_status = 'paid';
        }
        if ($newStatus === 'cancelled') {
            $this->cancelled_at = now();
            if ($this->payment_status === 'paid') {
                $this->refund_status = 'pending';
                $this->refund_amount = $this->total_amount;
            }
        }
        $this->save();

        $this->statusHistories()->create([
            'status' => $newStatus,
            'comment' => $comment ?? "Order status updated to {$newStatus}",
            'changed_by_user_id' => $changedBy,
        ]);

        return true;
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address_line1,
            $this->address_line2,
            $this->landmark ? "Near {$this->landmark}" : null,
            $this->city,
            $this->state . ' - ' . $this->pincode,
        ]);
        return implode(', ', $parts);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->order_status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'confirmed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'packed' => 'bg-purple-100 text-purple-800 border-purple-300',
            'ready_for_dispatch' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
            'out_for_delivery' => 'bg-orange-100 text-orange-800 border-orange-300',
            'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            'refund_pending' => 'bg-pink-100 text-pink-800 border-pink-300',
            'refunded' => 'bg-gray-100 text-gray-800 border-gray-300',
            default => 'bg-gray-100 text-gray-700 border-gray-300',
        };
    }
}
