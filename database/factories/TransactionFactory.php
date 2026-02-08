<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'asset_id' => \App\Models\Asset::factory(),
            'location_id' => \App\Models\Location::factory(),
            'type' => \App\Enums\TransactionType::BUY,
            'quantity' => $this->faker->randomFloat(8, 0.1, 10),
            'price_per_unit' => $this->faker->randomFloat(2, 10, 50000),
            'total_cost' => function (array $attributes) {
                return $attributes['quantity'] * $attributes['price_per_unit'];
            },
            'fee' => $this->faker->randomFloat(2, 0, 10),
            'transaction_date' => now(),
            'notes' => $this->faker->sentence,
        ];
    }
}
