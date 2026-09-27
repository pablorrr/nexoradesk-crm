<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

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
                'status' => 'pending',
                'priority' => 'high',
            ]);

        $response->assertStatus(201);

        $response->assertJsonPath(
            'data.title',
            'Testowe zadanie'
        );

        $response->assertJsonPath(
            'data.user_id',
            $user->id
        );

        $response->assertJsonPath(
            'data.created_by',
            $user->id
        );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Testowe zadanie',
            'user_id' => $user->id,
            'created_by' => $user->id,
            'status' => 'pending',
            'priority' => 'high',
        ]);
    }

    /**
     * Test that a user can only see their own tasks.
     */
    public function test_user_can_only_see_own_tasks(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $taskA = Task::factory()->create([
            'user_id' => $userA->id,
            'created_by' => $userA->id,
            'title' => 'Task użytkownika A',
        ]);

        $taskB = Task::factory()->create([
            'user_id' => $userB->id,
            'created_by' => $userB->id,
            'title' => 'Task użytkownika B',
        ]);

        $response = $this
            ->actingAs($userA, 'sanctum')
            ->getJson('/api/v1/tasks');

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $taskA->id,
            'title' => 'Task użytkownika A',
        ]);

        $response->assertJsonMissing([
            'id' => $taskB->id,
            'title' => 'Task użytkownika B',
        ]);
    }

    /**
     * Test that a task can be soft deleted.
     */
    public function test_task_can_be_soft_deleted(): void
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'created_by' => $user->id,
            'title' => 'Task do usunięcia',
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->deleteJson("/api/v1/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
            'user_id' => $user->id,
        ]);
    }
}
