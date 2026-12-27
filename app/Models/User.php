<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'phone',
    'email',
    'password',
    'is_admin',
    'is_courier',
    'profile_photo',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_courier' => 'boolean',
            'courier_lat' => 'decimal:7',
            'courier_lng' => 'decimal:7',
            'courier_located_at' => 'datetime',
        ];
    }

    /**
     * Telefon raqamni formatidan qat’i nazar solishtirish uchun kalit.
     */
    public static function phoneKey(?string $phone): string
    {
        $digits = (string) preg_replace('/\D+/', '', (string) $phone);

        if (strlen($digits) === 9) {
            return '998'.$digits;
        }

        return $digits;
    }

    /**
     * @return Collection<int, User>
     */
    public static function withPhone(?string $phone): Collection
    {
        $key = self::phoneKey($phone);

        if (strlen($key) < 9) {
            return new Collection;
        }

        return self::query()
            ->whereNotNull('phone')
            ->orderBy('is_courier')
            ->orderBy('id')
            ->get()
            ->filter(fn (User $user): bool => self::phoneKey($user->phone) === $key)
            ->values();
    }

    public function savedAddresses(): HasMany
    {
        return $this->hasMany(SavedAddress::class);
    }

    public function courierOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'courier_id');
    }
}
