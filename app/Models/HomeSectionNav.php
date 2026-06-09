<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeSectionNav extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'badge_text',
        'image_url',
        'mobile_image_url',
        'type',
        'linked_id',
        'custom_url',
        'sort_order',
        'status',
        'open_in_new_tab',
    ];

    protected $casts = [
        'status' => 'boolean',
        'open_in_new_tab' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class, 'linked_id');
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class, 'linked_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'linked_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get the final dynamic URL based on type.
     */
    public function getUrlAttribute(): string
    {
        switch ($this->type) {
            case 'category':
                return $this->category ? route('frontend.category', $this->category->slug) : '#';
            case 'collection':
                return $this->collection ? route('frontend.collection', $this->collection->slug) : '#';
            case 'brand':
                return $this->brand ? route('frontend.search', ['brand' => $this->brand->slug]) : '#';
            case 'featured_products':
                return route('frontend.collection', 'featured');
            case 'bestseller':
                return route('frontend.collection', 'bestsellers');
            case 'sale':
                return route('frontend.collection', 'sale');
            case 'new_arrivals':
                return route('frontend.collection', 'new-arrivals');
            case 'custom_url':
            default:
                return $this->custom_url ? url($this->custom_url) : '#';
        }
    }

    /**
     * Get the final image URL with fallbacks.
     */
    public function getFinalImageUrlAttribute(): string
    {
        if ($this->image_url) {
            return $this->image_url;
        }

        switch ($this->type) {
            case 'category':
                return $this->category->image_url ?? '';
            case 'collection':
                return $this->collection->image_url ?? '';
            case 'brand':
                return $this->brand->logo_url ?? '';
            default:
                return '';
        }
    }
}
