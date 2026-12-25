<?php

namespace Database\Factories;

use App\Models\LoyaltyCoinTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoyaltyCoinTransaction>
 */
class LoyaltyCoinTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => null,
            'type' => 'earned',
            'coins_delta' => 10,
            'balance_after' => 10,
            'description' => 'Loyalty coins earned.',
        ];
    }
}
