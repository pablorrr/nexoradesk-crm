<?php

use App\Models\User;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can get contacts list', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test-token')->plainTextToken;

    Contact::factory()->count(3)->create();

    $response = $this->withToken($token)
        ->get('/api/v1/contacts', ['Accept' => 'application/json']);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'first_name',
                    'last_name',
                    'email',
                ],
            ],
            'meta' => [
                'current_page',
                'per_page',
                'total',
                'last_page',
            ],
        ]);
});

test('can create contact', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test-token')->plainTextToken;

    $contactData = [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
    ];

    $response = $this->withToken($token)
        ->post('/api/v1/contacts', $contactData, ['Accept' => 'application/json']);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'first_name',
                'last_name',
                'email',
            ],
        ]);

    $this->assertDatabaseHas('contacts', [
        'email' => 'john@example.com',
    ]);
});

test('cannot create contact without authentication', function () {
    $contactData = [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
    ];

    $response = $this->post('/api/v1/contacts', $contactData, ['Accept' => 'application/json']);

    $response->assertStatus(401);
});
