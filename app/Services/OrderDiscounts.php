<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderDiscounts
{
    private const SETTINGS_KEY = 'loyalty';

    /**
     * @return array{earn_percent: int, max_spend_percent: int}
     */
    public function loyaltySettings(): array
    {
        $stored = json_decode((string) DB::table('app_settings')->where('key', self::SETTINGS_KEY)->value('value'), true);

        return [
            'earn_percent' => (int) ($stored['earn_percent'] ?? 3),
            'max_spend_percent' => (int) ($stored['max_spend_percent'] ?? 20),
        ];
    }

    public function saveLoyaltySettings(int $earnPercent, int $maxSpendPercent): void
    {
        DB::table('app_settings')->updateOrInsert(
            ['key' => self::SETTINGS_KEY],
            [
                'value' => json_encode(['earn_percent' => $earnPercent, 'max_spend_percent' => $maxSpendPercent]),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Yakunlangan buyurtmalardan yig‘ilgan bonusdan band qilinganlari ayiriladi.
     */
    public function bonusBalance(User $user): int
    {
        $earned = (int) Order::query()->where('user_id', $user->id)->where('status', 'completed')->sum('bonus_earned');
        $spent = (int) Order::query()->where('user_id', $user->id)->where('status', '!=', 'cancelled')->sum('bonus_used');

        return max(0, $earned - $spent);
    }

    /**
     * @throws ValidationException
     */
    public function findUsablePromo(string $code, User $user, float $subtotal): PromoCode
    {
        $promo = PromoCode::query()->where('code', PromoCode::normalize($code))->where('is_active', true)->first();

        if (! $promo) {
            throw ValidationException::withMessages(['promo_code' => 'Bunday promokod topilmadi.']);
        }

        if ($promo->isExpired()) {
            throw ValidationException::withMessages(['promo_code' => 'Bu promokodning muddati tugagan.']);
        }

        if ($subtotal < $promo->min_order) {
            throw ValidationException::withMessages([
                'promo_code' => 'Bu promokod '.number_format($promo->min_order, 0, '.', ' ').' so‘mdan yuqori buyurtma uchun.',
            ]);
        }

        $usages = $promo->orders()->where('status', '!=', 'cancelled');

        if ($promo->usage_limit !== null && (clone $usages)->count() >= $promo->usage_limit) {
            throw ValidationException::withMessages(['promo_code' => 'Bu promokoddan foydalanish limiti tugagan.']);
        }

        if ($promo->once_per_user && (clone $usages)->where('user_id', $user->id)->exists()) {
            throw ValidationException::withMessages(['promo_code' => 'Siz bu promokoddan allaqachon foydalangansiz.']);
        }

        return $promo;
    }

    /**
     * @return array{promo_code_id: ?int, promo_code: ?string, promo_discount: int, bonus_used: int, bonus_earned: int}
     *
     * @throws ValidationException
     */
    public function calculate(User $user, float $subtotal, ?string $promoCode, bool $useBonus): array
    {
        $promo = filled($promoCode) ? $this->findUsablePromo((string) $promoCode, $user, $subtotal) : null;
        $promoDiscount = $promo?->discountFor($subtotal) ?? 0;
        $remaining = max(0, $subtotal - $promoDiscount);
        $settings = $this->loyaltySettings();

        $bonusUsed = 0;
        if ($useBonus) {
            $limit = (int) floor($remaining * $settings['max_spend_percent'] / 100);
            $bonusUsed = min($this->bonusBalance($user), $limit);
        }

        return [
            'promo_code_id' => $promo?->id,
            'promo_code' => $promo?->code,
            'promo_discount' => $promoDiscount,
            'bonus_used' => $bonusUsed,
            'bonus_earned' => (int) floor(($remaining - $bonusUsed) * $settings['earn_percent'] / 100),
        ];
    }
}
