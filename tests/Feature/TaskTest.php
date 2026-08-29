<?php

namespace Tests\Feature;

use App\Models\User;
//use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
  //  use RefreshDatabase;

    /**
     * Test creating a task through the API.
     */
    public function test_task_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/v1/tasks', [
                'title' => 'Testowe zadanie',
                'description' => 'Test modułu Tasks',
                'status' => 'todo',
                'priority' => 'high',
                'user_id' => $user->id,
                'created_by' => $user->id,
            ]);

        $response->assertStatus(201);

        $response->assertJsonPath(
            'data.title',
            'Testowe zadanie'
        );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Testowe zadanie',
            'user_id' => $user->id,
            'created_by' => $user->id,
        ]);
    }
}
