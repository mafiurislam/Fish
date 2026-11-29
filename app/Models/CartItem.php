<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'variant_id',
        'quantity',
        'weight_kg',
        'unit_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'weight_kg' => 'decimal:3',
        'unit_price' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function getSubtotalAttribute(): float
    {
        return round((float) $this->unit_price * (float) $this->quantity, 2);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->variant) {
            return "{$this->product->name} - {$this->variant->name}";
        }
        if ($this->weight_kg) {
            $grams = round($this->weight_kg * 1000);
            $label = $grams >= 1000 ? ($this->weight_kg . ' kg') : ($grams . ' g');
            return "{$this->product->name} ({$label})";
        }
        return $this->product->name;
    }
}
