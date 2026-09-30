<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DealTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_see_their_deals(): void
    {
        $user = User::factory()->create();

        $deal = Deal::factory()->create([
            'user_id' => $user->id,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/deals');

        // Pokaż pełną odpowiedź API w przypadku błędu.
        $response->dump();

        $response->assertStatus(200);

        $response->assertJsonPath(
            'data.0.id',
            $deal->id
        );
    }
}
