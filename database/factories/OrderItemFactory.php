<?php

namespace Database\Factories;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => \App\Models\Order::factory(),
            'food_id' => \App\Models\Food::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'price' => fake()->numberBetween(500, 5000),
        ];
    }
}
