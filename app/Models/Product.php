<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'name_ru',
        'name_en',
        'category_id',
        'description',
        'description_ru',
        'description_en',
        'price',
        'image',
        'label',
        'is_active',
        'is_promo',
        'promo_price',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_promo' => 'boolean',
        'promo_price' => 'integer',
    ];

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeInCatalogOrder(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
