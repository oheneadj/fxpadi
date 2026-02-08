<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Holding>
 */
class HoldingFactory extends Factory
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
            'quantity' => $this->faker->randomFloat(8, 0.1, 10),
            'avg_cost' => $this->faker->randomFloat(2, 10, 50000),
        ];
    }
}
