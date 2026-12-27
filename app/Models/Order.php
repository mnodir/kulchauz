<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'address',
        'note',
        'latitude',
        'longitude',
        'branch_name',
        'distance_km',
        'courier_pay',
        'subtotal',
        'delivery_fee',
        'total',
        'delivery_type',
        'pickup_branch',
        'payment_method',
        'status',
        'courier_id',
        'user_id',
        'promo_code_id',
        'promo_code',
        'promo_discount',
        'bonus_used',
        'bonus_earned',
        'scheduled_at',
        'courier_settlement_id',
        'courier_settled',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'distance_km' => 'decimal:2',
            'courier_pay' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'promo_discount' => 'integer',
            'bonus_used' => 'integer',
            'bonus_earned' => 'integer',
            'scheduled_at' => 'datetime',
            'courier_settled' => 'boolean',
        ];
    }

    public function discountTotal(): int
    {
        return (int) $this->promo_discount + (int) $this->bonus_used;
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(OrderReview::class);
    }
}
