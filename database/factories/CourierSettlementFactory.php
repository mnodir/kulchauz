<?php

namespace Database\Factories;

use App\Models\CourierSettlement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourierSettlement>
 */
class CourierSettlementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'courier_id' => User::factory()->state(['is_courier' => true]),
            'courier_name' => fake()->name(),
            'orders_count' => 2,
            'cash_collected' => 100000,
            'courier_pay' => 20000,
            'balance' => 80000,
        ];
    }
}
