<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'image_url',
    ];

    public function getImageUrlAttribute(): string
    {
        $path = $this->image;

        if (!empty($path)) {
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
            // Check alt extension (.jpg <-> .svg)
            $alt = str_ends_with($clean, '.svg') ? str_replace('.svg', '.jpg', $clean) : str_replace('.jpg', '.svg', $clean);
            if (file_exists(public_path($alt))) {
                return asset($alt);
            }
        }

        // Check if category has a slug-based image in categories folder
        if (!empty($this->slug)) {
            $slugJpg = "images/categories/{$this->slug}.jpg";
            if (file_exists(public_path($slugJpg))) {
                return asset($slugJpg);
            }
            $slugSvg = "images/categories/{$this->slug}.svg";
            if (file_exists(public_path($slugSvg))) {
                return asset($slugSvg);
            }
        }

        // Subcategory fallback: use parent's image if available
        if ($this->parent_id && $this->parent) {
            return $this->parent->image_url;
        }

        return asset('images/placeholders/grocery-default.svg');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeParentsOnly($query)
    {
        return $query->whereNull('parent_id');
    }
}
