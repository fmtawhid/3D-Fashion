<?php

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Warehouse>
 */
class WarehouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city().' Store';

        return [
            'name' => $name,
            'code' => fake()->unique()->bothify('WH-####'),
            'address' => fake()->address(),
            'allow_negative_stock' => false,
            'is_default' => false,
        ];
    }
}
