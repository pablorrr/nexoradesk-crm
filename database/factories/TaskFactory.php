<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userId = User::query()->inRandomOrder()->value('id');

        return [
            'user_id' => $userId,
            'created_by' => $userId,

            'company_id' => Company::query()->inRandomOrder()->value('id'),
            'contact_id' => Contact::query()->inRandomOrder()->value('id'),
            'deal_id' => Deal::query()->inRandomOrder()->value('id'),

            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),

            'status' => fake()->randomElement([
                'pending',
                'in_progress',
                'completed',
                'cancelled',
            ]),

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
            ]),

            'due_date' => fake()->optional()->dateTimeBetween('now', '+30 days'),

            'completed_at' => null,
        ];
    }
}
