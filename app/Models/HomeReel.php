<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeReel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'video_url',
        'product_id',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Accessors for dynamic content
    public function getFinalTitleAttribute()
    {
        return $this->product ? $this->product->name : 'Unknown Product';
    }

    public function getFinalImageUrlAttribute()
    {
        if ($this->product) {
            $img = $this->product->images()->first();
            if ($img) return $img->image_url;
        }
        return 'https://ui-avatars.com/api/?name=Product';
    }

    public function getFinalPriceAttribute()
    {
        return $this->product ? '₹ ' . $this->product->price_range : 'N/A';
    }

    public function getFinalComparePriceAttribute()
    {
        $range = $this->product ? $this->product->compare_price_range : null;
        return $range ? '₹ ' . $range : null;
    }

    public function getFinalUrlAttribute()
    {
        return $this->product ? route('frontend.product.details', $this->product->slug) : '#';
    }
}
