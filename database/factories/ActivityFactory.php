<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'subject_type' => 'App\\Models\\Deal',
            'subject_id' => 1,

            'action' => fake()->randomElement([
                'created',
                'updated',
                'stage_changed',
                'deleted',
                'restored',
            ]),

            'description' => fake()->sentence(),

            'old_value' => null,

            'new_value' => null,
        ];
    }
}
