<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'sku',
        'brand',
        'short_description',
        'description',
        'product_type',
        'base_unit',
        'base_price',
        'per_piece_price',
        'compare_price',
        'is_loose_weight',
        'weight_increment_kg',
        'min_weight_kg',
        'max_weight_kg',
        'min_order_quantity',
        'max_order_quantity',
        'stock_quantity',
        'low_stock_threshold',
        'manage_stock',
        'in_stock',
        'freshness_info',
        'storage_tips',
        'batch_number',
        'expiry_date',
        'country_of_origin',
        'is_featured',
        'is_best_seller',
        'is_todays_offer',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'per_piece_price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_loose_weight' => 'boolean',
        'weight_increment_kg' => 'decimal:3',
        'min_weight_kg' => 'decimal:3',
        'max_weight_kg' => 'decimal:3',
        'min_order_quantity' => 'decimal:2',
        'max_order_quantity' => 'decimal:2',
        'stock_quantity' => 'decimal:2',
        'low_stock_threshold' => 'decimal:2',
        'manage_stock' => 'boolean',
        'in_stock' => 'boolean',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_todays_offer' => 'boolean',
        'is_active' => 'boolean',
        'expiry_date' => 'date',
    ];

    protected $appends = [
        'main_image_url',
        'main_media_is_video',
        'discount_percentage',
    ];

    protected static function booted(): void
    {
        static::saved(function ($product) {
            $product->ensureImageExists();
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('price');
    }

    public function activeVariants()
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true)->orderBy('price');
    }

    public function defaultVariant()
    {
        return $this->hasOne(ProductVariant::class)->where('is_default', true);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class)->latest();
    }

    /**
     * Resolve default relative image path matching product name, slug, or category
     */
    public function resolveDefaultImagePath(): string
    {
        if (!empty($this->slug)) {
            $slugJpg = "images/products/{$this->slug}.jpg";
            if (file_exists(public_path($slugJpg))) {
                return $slugJpg;
            }
        }

        $term = strtolower(($this->slug ?? '') . ' ' . ($this->name ?? ''));

        $fishStems = [
            'betta' => 'images/categories/betta-fish.jpg',
            'goldfish' => 'images/categories/goldfish.jpg',
            'oranda' => 'images/categories/goldfish.jpg',
            'ranchu' => 'images/categories/goldfish.jpg',
            'guppy' => 'images/categories/guppy-fish.jpg',
            'angelfish' => 'images/categories/angelfish.jpg',
            'scalare' => 'images/categories/angelfish.jpg',
            'molly' => 'images/categories/molly-fish.jpg',
            'tetra' => 'images/categories/tetra-fish.jpg',
            'discus' => 'images/categories/discus-fish.jpg',
            'oscar' => 'images/categories/oscar-fish.jpg',
            'cichlid' => 'images/categories/cichlid-fish.jpg',
            'koi' => 'images/categories/koi-fish.jpg',
            'arowana' => 'images/categories/arowana-fish.jpg',
            'gourami' => 'images/categories/gourami-fish.jpg',
        ];

        foreach ($fishStems as $stem => $imgPath) {
            if (str_contains($term, $stem) && file_exists(public_path($imgPath))) {
                return $imgPath;
            }
        }

        $stems = [
            'tomato' => ['images/products/tomatoes.jpg', 'images/products/tomatoes.svg'],
            'tamatar' => ['images/products/tomatoes.jpg', 'images/products/tomatoes.svg'],
            'onion' => ['images/products/onions.jpg', 'images/products/onions.svg'],
            'pyaz' => ['images/products/onions.jpg', 'images/products/onions.svg'],
            'potato' => ['images/products/potatoes.jpg', 'images/products/potatoes.svg'],
            'aloo' => ['images/products/potatoes.jpg', 'images/products/potatoes.svg'],
            'cauliflower' => ['images/products/cauliflower.jpg', 'images/products/cauliflower.svg'],
            'gobi' => ['images/products/cauliflower.jpg', 'images/products/cauliflower.svg'],
            'phool' => ['images/products/cauliflower.jpg', 'images/products/cauliflower.svg'],
            'broccoli' => ['images/products/broccoli.jpg', 'images/products/broccoli.svg'],
            'cucumber' => ['images/products/cucumber.jpg', 'images/products/cucumber.svg'],
            'kheera' => ['images/products/cucumber.jpg', 'images/products/cucumber.svg'],
            'carrot' => ['images/products/carrots.jpg', 'images/products/carrots.svg'],
            'gajar' => ['images/products/carrots.jpg', 'images/products/carrots.svg'],
            'coriander' => ['images/products/coriander.jpg', 'images/products/coriander.svg'],
            'kothmir' => ['images/products/coriander.jpg', 'images/products/coriander.svg'],
            'dhaniya' => ['images/products/coriander.jpg', 'images/products/coriander.svg'],
            'palak' => ['images/products/palak.jpg', 'images/products/palak.svg'],
            'spinach' => ['images/products/palak.jpg', 'images/products/palak.svg'],
            'saag' => ['images/products/palak.jpg', 'images/products/palak.svg'],
            'banana' => ['images/products/bananas.jpg', 'images/products/bananas.svg'],
            'kela' => ['images/products/bananas.jpg', 'images/products/bananas.svg'],
            'apple' => ['images/products/apples.jpg', 'images/products/apples.svg'],
            'seb' => ['images/products/apples.jpg', 'images/products/apples.svg'],
            'pomegranate' => ['images/products/pomegranate.jpg', 'images/products/pomegranate.svg'],
            'anar' => ['images/products/pomegranate.jpg', 'images/products/pomegranate.svg'],
            'rice' => ['images/products/basmati-rice.jpg', 'images/products/basmati-rice.svg'],
            'chawal' => ['images/products/basmati-rice.jpg', 'images/products/basmati-rice.svg'],
            'basmati' => ['images/products/basmati-rice.jpg', 'images/products/basmati-rice.svg'],
            'atta' => ['images/products/aashirvaad-atta.jpg', 'images/products/aashirvaad-atta.svg'],
            'wheat' => ['images/products/aashirvaad-atta.jpg', 'images/products/aashirvaad-atta.svg'],
            'flour' => ['images/products/aashirvaad-atta.jpg', 'images/products/aashirvaad-atta.svg'],
            'chakki' => ['images/products/aashirvaad-atta.jpg', 'images/products/aashirvaad-atta.svg'],
            'dal' => ['images/products/toor-dal.jpg', 'images/products/toor-dal.svg'],
            'toor' => ['images/products/toor-dal.jpg', 'images/products/toor-dal.svg'],
            'lentil' => ['images/products/toor-dal.jpg', 'images/products/toor-dal.svg'],
            'biscuit' => ['images/products/parle-g.jpg', 'images/products/parle-g.svg'],
            'parle' => ['images/products/parle-g.jpg', 'images/products/parle-g.svg'],
            'good day' => ['images/products/good-day.jpg', 'images/products/good-day.svg'],
            'cookie' => ['images/products/good-day.jpg', 'images/products/good-day.svg'],
            'oil' => ['images/products/fortune-oil.jpg', 'images/products/fortune-oil.svg'],
            'sunflower' => ['images/products/fortune-oil.jpg', 'images/products/fortune-oil.svg'],
            'tel' => ['images/products/fortune-oil.jpg', 'images/products/fortune-oil.svg'],
            'ghee' => ['images/products/amul-ghee.jpg', 'images/products/amul-ghee.svg'],
            'makhan' => ['images/products/amul-ghee.jpg', 'images/products/amul-ghee.svg'],
            'milk' => ['images/products/amul-milk.jpg', 'images/products/amul-milk.svg'],
            'doodh' => ['images/products/amul-milk.jpg', 'images/products/amul-milk.svg'],
            'taaza' => ['images/products/amul-milk.jpg', 'images/products/amul-milk.svg'],
            'paneer' => ['images/products/amul-paneer.jpg', 'images/products/amul-paneer.svg'],
            'cheese' => ['images/products/amul-paneer.jpg', 'images/products/amul-paneer.svg'],
            'egg' => ['images/products/farm-eggs.jpg', 'images/products/farm-eggs.svg'],
            'anda' => ['images/products/farm-eggs.jpg', 'images/products/farm-eggs.svg'],
        ];

        foreach ($stems as $stem => $paths) {
            if (str_contains($term, $stem)) {
                foreach ((array)$paths as $p) {
                    if (file_exists(public_path($p))) {
                        return $p;
                    }
                }
            }
        }

        // Category-based mapping
        if ($this->category_id) {
            $cat = $this->category ?? Category::find($this->category_id);
            if ($cat && !empty($cat->slug)) {
                $catJpg = 'images/categories/' . $cat->slug . '.jpg';
                if (file_exists(public_path($catJpg))) {
                    return $catJpg;
                }
                $catImg = 'images/categories/' . $cat->slug . '.svg';
                if (file_exists(public_path($catImg))) {
                    return $catImg;
                }
            }
        }

        return 'images/placeholders/grocery-default.svg';
    }

    /**
     * Ensure every product has at least one associated ProductImage record
     */
    public function ensureImageExists(): void
    {
        if ($this->images()->count() === 0) {
            $defaultPath = $this->resolveDefaultImagePath();
            $this->images()->create([
                'image_path' => $defaultPath,
                'alt_text' => $this->name,
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }
    }

    // Accessors
    public function getMainImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        if ($primary && !empty($primary->image_path)) {
            $path = $primary->image_path;
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            $clean = ltrim($path, '/');
            if (str_starts_with($clean, 'uploads/')) {
                return asset($clean);
            }
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            if (file_exists(public_path('storage/' . $clean))) {
                return asset('storage/' . $clean);
            }
            // Swap extension if svg <-> jpg
            $alt = str_ends_with($clean, '.svg') ? str_replace('.svg', '.jpg', $clean) : str_replace('.jpg', '.svg', $clean);
            if (file_exists(public_path($alt))) {
                return asset($alt);
            }
        }

        $defaultPath = $this->resolveDefaultImagePath();
        return asset($defaultPath);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        return $this->main_image_url;
    }

    public function getMainMediaIsVideoAttribute(): bool
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        return $primary ? (bool) $primary->is_video : false;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->base_price) {
            return round((($this->compare_price - $this->base_price) / $this->compare_price) * 100);
        }
        return null;
    }

    public function getFormattedPerPiecePriceAttribute(): ?string
    {
        if ($this->per_piece_price === null) {
            return null;
        }

        $value = (float) $this->per_piece_price;
        if ($value <= 0) {
            return null;
        }

        return floor($value) == $value
            ? number_format($value, 0, '.', '')
            : number_format($value, 2, '.', '');
    }

    /**
     * Calculate price strictly on the server:
     * - If variantId is provided, use that variant's price.
     * - If loose weight ($weightKg) is provided, calculate price = base_price * weightKg.
     * - Otherwise base_price * quantity.
     */
    public function calculateUnitPrice(?int $variantId = null, ?float $weightKg = null): float
    {
        if ($variantId) {
            $variant = $this->variants->find($variantId);
            if ($variant) {
                return (float) $variant->price;
            }
        }

        if ($this->is_loose_weight && $weightKg && $weightKg > 0) {
            // Loose weight pricing: e.g. base_price (₹40/kg) * 0.25kg = ₹10
            return round((float) $this->base_price * $weightKg, 2);
        }

        return (float) $this->base_price;
    }

    /**
     * Helper for gram/kg loose produce pricing
     */
    public function calculatePriceForWeight(float $weightKg): float
    {
        return $this->calculateUnitPrice(null, $weightKg);
    }

    /**
     * Check if requested item/variant/weight has sufficient stock
     */
    public function hasStock(float $quantity = 1, ?int $variantId = null, ?float $weightKg = null): bool
    {
        if (!$this->manage_stock) {
            return true;
        }

        if ($variantId) {
            $variant = $this->variants->find($variantId);
            if ($variant) {
                return $variant->stock_quantity >= $quantity;
            }
        }

        $neededStock = $this->is_loose_weight && $weightKg ? ($weightKg * $quantity) : $quantity;
        return $this->stock_quantity >= $neededStock;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true);
    }

    public function scopeTodaysOffers($query)
    {
        return $query->where('is_todays_offer', true);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) {
            return $query;
        }

        $cleaned = trim($term);
        return $query->where(function ($q) use ($cleaned) {
            $q->where('name', 'like', "%{$cleaned}%")
              ->orWhere('sku', 'like', "%{$cleaned}%")
              ->orWhere('brand', 'like', "%{$cleaned}%")
              ->orWhere('description', 'like', "%{$cleaned}%")
              ->orWhereHas('category', function ($catQ) use ($cleaned) {
                  $catQ->where('name', 'like', "%{$cleaned}%");
              });
        });
    }
}
