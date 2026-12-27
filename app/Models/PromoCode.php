<?php

namespace App\Models;

use Database\Factories\PromoCodeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    /** @use HasFactory<PromoCodeFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order',
        'usage_limit',
        'once_per_user',
        'expires_on',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_order' => 'integer',
            'usage_limit' => 'integer',
            'once_per_user' => 'boolean',
            'expires_on' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public static function normalize(string $code): string
    {
        return mb_strtoupper(trim($code));
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_on !== null && $this->expires_on->lt(today());
    }

    public function discountFor(float $subtotal): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($subtotal * $this->value / 100)
            : $this->value;

        return max(0, min($discount, (int) floor($subtotal)));
    }
}
