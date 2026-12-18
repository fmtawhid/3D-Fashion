<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'order_number' => 'OL-'.strtoupper(Str::random(10)),
            'confirmation_token' => Str::uuid()->toString(),
            'channel' => 'online',
            'status' => 'pending',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->phoneNumber(),
            'shipping_address' => fake()->streetAddress(),
            'shipping_city' => fake()->city(),
            'shipping_postal_code' => fake()->postcode(),
            'shipping_country' => fake()->country(),
            'subtotal' => 100,
            'discount' => 0,
            'tax' => 0,
            'shipping' => 0,
            'total' => 100,
        ];
    }
}
