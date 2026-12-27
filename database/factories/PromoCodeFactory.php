<?php

namespace Database\Factories;

use App\Models\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromoCode>
 */
class PromoCodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('KULCHA###')),
            'type' => 'percent',
            'value' => 10,
            'min_order' => 0,
            'usage_limit' => null,
            'once_per_user' => true,
            'expires_on' => null,
            'is_active' => true,
        ];
    }

    public function fixed(int $amount): static
    {
        return $this->state(fn (): array => ['type' => 'fixed', 'value' => $amount]);
    }

    public function expired(): static
    {
        return $this->state(fn (): array => ['expires_on' => today()->subDay()]);
    }
}
