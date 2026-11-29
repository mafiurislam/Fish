<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'unit_multiplier',
        'unit_label',
        'price',
        'compare_price',
        'stock_quantity',
        'min_order_qty',
        'max_order_qty',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'unit_multiplier' => 'decimal:3',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'stock_quantity' => 'decimal:2',
        'min_order_qty' => 'decimal:2',
        'max_order_qty' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }
        return null;
    }
}
