<?php

namespace Database\Factories;

use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'value' => fake()->randomFloat(2, 1000, 100000),
            'currency' => 'USD',
            'probability' => fake()->numberBetween(0, 100),
            'expected_close_date' => fake()->optional()->dateTimeBetween('now', '+6 months'),
            'actual_close_date' => fake()->optional()->date(),
            'description' => fake()->optional()->paragraph(),
            'notes' => fake()->optional()->sentence(),
            'is_won' => false,
            'is_lost' => false,
        ];
    }
}
