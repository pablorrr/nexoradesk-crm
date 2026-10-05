<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_activities(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        Activity::create([
            'user_id' => $user->id,
            'subject_type' => $company->getMorphClass(),
            'subject_id' => $company->id,
            'action' => 'created',
            'description' => 'Company was created.',
        ]);

        $response = $this->getJson('/api/v1/activities');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'subject_type',
                        'subject_id',
                        'action',
                        'description',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);

        $response->assertJsonFragment([
            'action' => 'created',
            'description' => 'Company was created.',
        ]);
    }

    public function test_user_cannot_see_another_users_activities(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Sanctum::actingAs($user);

        $company = Company::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        Activity::create([
            'user_id' => $otherUser->id,
            'subject_type' => $company->getMorphClass(),
            'subject_id' => $company->id,
            'action' => 'created',
            'description' => 'Private activity.',
        ]);

        $response = $this->getJson('/api/v1/activities');

        $response
            ->assertOk()
            ->assertJsonMissing([
                'description' => 'Private activity.',
            ]);
    }

    public function test_authenticated_user_can_get_single_activity(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $activity = Activity::create([
            'user_id' => $user->id,
            'subject_type' => $company->getMorphClass(),
            'subject_id' => $company->id,
            'action' => 'updated',
            'description' => 'Company was updated.',
        ]);

        $response = $this->getJson(
            "/api/v1/activities/{$activity->id}"
        );

        $response
            ->assertOk()
            ->assertJsonPath('data.id', $activity->id)
            ->assertJsonPath('data.action', 'updated')
            ->assertJsonPath(
                'data.description',
                'Company was updated.'
            );
    }

    public function test_user_cannot_get_another_users_activity(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Sanctum::actingAs($user);

        $company = Company::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $activity = Activity::create([
            'user_id' => $otherUser->id,
            'subject_type' => $company->getMorphClass(),
            'subject_id' => $company->id,
            'action' => 'created',
            'description' => 'Private activity.',
        ]);

        $response = $this->getJson(
            "/api/v1/activities/{$activity->id}"
        );

        $response->assertNotFound();
    }
}
