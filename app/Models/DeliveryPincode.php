<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryPincode extends Model
{
    use HasFactory;

    protected $fillable = [
        'pincode',
        'area_name',
        'city',
        'state',
        'delivery_charge',
        'min_order_amount',
        'free_delivery_threshold',
        'estimated_delivery_hours',
        'is_active',
    ];

    protected $casts = [
        'delivery_charge' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'free_delivery_threshold' => 'decimal:2',
        'estimated_delivery_hours' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
