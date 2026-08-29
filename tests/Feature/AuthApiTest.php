<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can register user', function () {
    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ];

    $response = $this->post('/api/v1/register', $userData, ['Accept' => 'application/json']);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                ],
                'token',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'john@example.com',
    ]);
});

test('can login user', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $loginData = [
        'email' => $user->email,
        'password' => 'password123',
    ];

    $response = $this->post('/api/v1/login', $loginData, ['Accept' => 'application/json']);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                ],
                'token',
            ],
        ]);
});

test('cannot login with invalid credentials', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $loginData = [
        'email' => $user->email,
        'password' => 'wrongpassword',
    ];

    $response = $this->post('/api/v1/login', $loginData, ['Accept' => 'application/json']);

    $response->assertStatus(422);
});
