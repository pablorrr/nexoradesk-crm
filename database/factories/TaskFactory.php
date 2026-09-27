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
        // Wybieramy użytkownika, do którego będzie należał task.
        $userId = User::query()->inRandomOrder()->value('id');

        return [
            'user_id' => $userId,
            'created_by' => $userId,

            // Powiązane rekordy muszą należeć do tego samego użytkownika.
            'company_id' => Company::query()
                ->where('user_id', $userId)
                ->inRandomOrder()
                ->value('id'),

            'contact_id' => Contact::query()
                ->where('user_id', $userId)
                ->inRandomOrder()
                ->value('id'),

            'deal_id' => Deal::query()
                ->where('user_id', $userId)
                ->inRandomOrder()
                ->value('id'),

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

            'due_date' => fake()->optional()->dateTimeBetween(
                'now',
                '+30 days'
            ),

            'completed_at' => null,
        ];
    }
}
