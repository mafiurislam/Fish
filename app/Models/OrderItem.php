<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'product_name',
        'variant_name',
        'unit_label',
        'product_type',
        'image_url',
        'quantity',
        'weight_kg',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'weight_kg' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function getFormattedItemSummaryAttribute(): string
    {
        if ($this->variant_name) {
            return "{$this->product_name} ({$this->variant_name})";
        }
        if ($this->weight_kg) {
            $grams = round($this->weight_kg * 1000);
            $weightStr = $grams >= 1000 ? ($this->weight_kg . ' kg') : ($grams . ' g');
            return "{$this->product_name} ({$weightStr})";
        }
        return $this->product_name;
    }

    public function getImageUrlAttribute(?string $value): string
    {
        if (!empty($value)) {
            return $value;
        }
        if ($this->product) {
            return $this->product->main_image_url;
        }
        return asset('images/placeholders/grocery-default.svg');
    }

    public function getProductImageAttribute(): string
    {
        return $this->image_url;
    }
}
