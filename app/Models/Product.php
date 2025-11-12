<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'compare_price', 
        'category_id', 'brand_id', 'is_visible', 'sku'
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    // Primary image relationship
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['id' => 'max'], function ($query) {
            $query->where('is_primary', true);
        });
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Average rating accessor
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Review count accessor
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }
}