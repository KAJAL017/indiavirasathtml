<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeSection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'type',
        'collection_id',
        'banner_url',
        'mobile_banner_url',
        'link_url',
        'content',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'content' => 'array',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function collection()
    {
        return $this->belongsTo(Collection::class);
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

    // Helper to get products if it's a product grid
    public function getProducts($limit = 4)
    {
        if ($this->type !== 'product_grid' || !$this->collection) {
            return collect();
        }

        return $this->collection->products()->active()->take($limit)->get();
    }
}
