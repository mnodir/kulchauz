<?php

namespace App\Models;

use Database\Factories\CourierSettlementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourierSettlement extends Model
{
    /** @use HasFactory<CourierSettlementFactory> */
    use HasFactory;

    protected $fillable = [
        'courier_id',
        'courier_name',
        'orders_count',
        'cash_collected',
        'courier_pay',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'orders_count' => 'integer',
            'cash_collected' => 'integer',
            'courier_pay' => 'integer',
            'balance' => 'integer',
        ];
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}
