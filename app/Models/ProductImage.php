<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'url',
        'is_video',
        'media_type',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getIsVideoAttribute(): bool
    {
        $path = strtolower($this->image_path ?? '');
        foreach (['.mp4', '.webm', '.ogg', '.mov', '.m4v', '.avi', '.mkv'] as $ext) {
            if (str_ends_with($path, $ext)) {
                return true;
            }
        }
        return false;
    }

    public function getMediaTypeAttribute(): string
    {
        return $this->is_video ? 'video' : 'image';
    }

    public function getUrlAttribute(): string
    {
        $path = $this->image_path;
        if (empty($path)) {
            return asset('images/placeholders/grocery-default.svg');
        }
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
        if (!$this->is_video) {
            $alt = str_ends_with($clean, '.svg') ? str_replace('.svg', '.jpg', $clean) : str_replace('.jpg', '.svg', $clean);
            if (file_exists(public_path($alt))) {
                return asset($alt);
            }
        }
        return asset('images/placeholders/grocery-default.svg');
    }
}
