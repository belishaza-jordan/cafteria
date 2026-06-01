<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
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
            'amount' => fake()->numberBetween(1000, 10000),
            'payment_method' => fake()->randomElement(['cash', 'card', 'mobile_money']),
            'payment_date' => now(),
            'status' => 'completed',
        ];
    }
}
