<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSetItem extends Model
{
    protected $fillable = [
        'product_set_id',
        'product_id',
        'quantity',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productSet(): BelongsTo
    {
        return $this->belongsTo(ProductSet::class);
    }
}
