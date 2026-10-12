<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Endpoint raportów wymaga uwierzytelnienia.
     */
    public function test_reports_require_authentication(): void
    {
        $response = $this->getJson('/api/v1/reports');

        $response->assertUnauthorized();
    }

    /**
     * Raport zwraca oczekiwaną strukturę danych.
     */
    public function test_authenticated_user_can_get_reports(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/reports');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'sales' => [
                        'total_deals',
                        'won_deals',
                        'lost_deals',
                        'won_value_by_currency',
                    ],
                    'monthly_sales' => [
                        'year',
                        'items',
                    ],
                    'tasks' => [
                        'completed',
                        'pending',
                        'overdue',
                    ],
                ],
            ]);
    }

    /**
     * Raport uwzględnia tylko deale zalogowanego użytkownika.
     */
    public function test_sales_report_only_includes_current_users_deals(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Deal::factory()->create([
            'user_id' => $user->id,
            'value' => 1000,
            'currency' => 'PLN',
            'is_won' => true,
            'is_lost' => false,
            'actual_close_date' => now()->toDateString(),
        ]);

        Deal::factory()->create([
            'user_id' => $otherUser->id,
            'value' => 5000,
            'currency' => 'PLN',
            'is_won' => true,
            'is_lost' => false,
            'actual_close_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/reports');

        $response
            ->assertOk()
            ->assertJsonPath('data.sales.total_deals', 1)
            ->assertJsonPath('data.sales.won_deals', 1)
            ->assertJsonPath('data.sales.lost_deals', 0)
            ->assertJsonPath(
                'data.sales.won_value_by_currency.0.currency',
                'PLN'
            )
            ->assertJsonPath(
                'data.sales.won_value_by_currency.0.total',
                1000
            );
    }

    /**
     * Raport uwzględnia tylko zadania zalogowanego użytkownika.
     */
    public function test_task_report_only_includes_current_users_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Task::factory()->create([
            'user_id' => $user->id,
            'status' => 'completed',
            'due_date' => now(),
            'completed_at' => now(),
        ]);

        Task::factory()->create([
            'user_id' => $otherUser->id,
            'status' => 'completed',
            'due_date' => now(),
            'completed_at' => now(),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/reports');

        $response
            ->assertOk()
            ->assertJsonPath('data.tasks.completed', 1);
    }
}
