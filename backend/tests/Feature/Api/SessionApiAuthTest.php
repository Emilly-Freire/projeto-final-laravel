<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_from_the_frontend_api(): void
    {
        $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/v1/register', [
                'name' => 'Novo Usuário',
                'email' => 'novo@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'novo@example.com')
            ->assertJsonPath('data.role', 'USER');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'novo@example.com']);
    }

    public function test_a_user_can_login_with_email_and_password_from_the_frontend_api(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->withHeader('Origin', 'http://localhost:5173')
            ->postJson('/api/v1/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.role', 'USER');

        $this->assertAuthenticatedAs($user);
    }
}
