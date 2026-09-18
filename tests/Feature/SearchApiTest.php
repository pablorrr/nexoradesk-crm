<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User can search for their own company.
     */
    public function test_user_can_search_their_own_company(): void
    {
        $user = User::factory()->create();

        $company = Company::factory()->create([
            'user_id' => $user->id,
            'name' => 'ABC Technology',
        ]);

        $response = $this
            ->actingAs($user, 'sanctum')
            ->getJson('/api/v1/search?q=ABC');

        $response
            ->assertStatus(200)
            ->assertJsonPath(
                'data.companies.0.id',
                $company->id
            )
            ->assertJsonPath(
                'data.companies.0.name',
                'ABC Technology'
            );
    }
}
