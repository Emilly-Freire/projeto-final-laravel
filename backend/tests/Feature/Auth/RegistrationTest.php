<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
<<<<<<< HEAD:backend/tests/Feature/Auth/RegistrationTest.php
=======
        $this->assertSame('USER', User::where('email', 'test@example.com')->firstOrFail()->role->name);
>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77:tests/Feature/Auth/RegistrationTest.php
    }
}
