<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HeaderNavigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'linked_id',
        'custom_url',
        'image_url',
        'mobile_image_url',
        'badge_text',
        'sort_order',
        'status',
        'open_in_new_tab',
    ];

    protected $casts = [
        'status' => 'boolean',
        'open_in_new_tab' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('header_nav_items');
        });

        static::deleted(function () {
            Cache::forget('header_nav_items');
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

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

    public function getUrlAttribute(): string
    {
        if (empty($this->custom_url)) {
            return '#';
        }

        // If it's a full URL (starts with http or /), return as is
        if (str_starts_with($this->custom_url, 'http') || str_starts_with($this->custom_url, '/')) {
            return $this->custom_url;
        }

        return match ($this->type) {
            'category' => route('frontend.category', ['slug' => $this->custom_url]),
            'collection' => route('frontend.collection', ['slug' => $this->custom_url]),
            'brand' => route('frontend.brand', ['slug' => $this->custom_url]),
            'custom_url' => $this->custom_url,
            default => $this->custom_url,
        };
    }

    public function getFinalImageUrlAttribute(): ?string
    {
        return $this->image_url ?: ($this->category?->image_url ?? $this->collection?->image_url ?? $this->brand?->image_url ?? null);
    }
}
