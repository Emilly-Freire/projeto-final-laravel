<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_callback_creates_a_non_admin_user_and_logs_them_in(): void
    {
        $this->mockGoogleUser([
            'id' => 'google-user-123',
            'name' => 'Pessoa Teste',
            'email' => 'pessoa@example.com',
            'verified_email' => true,
        ]);

        $response = $this->get(route('google.callback'));

        $user = User::where('email', 'pessoa@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('USER', $user->role->name);
        $this->assertNotSame('ADMIN', $user->role->name);
        $this->assertSame('google-user-123', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_google_callback_does_not_take_over_an_existing_email_account(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $this->mockGoogleUser([
            'id' => 'google-user-456',
            'name' => 'Pessoa Existente',
            'email' => $existingUser->email,
            'verified_email' => true,
        ]);

        $response = $this->get(route('google.callback'));

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_google_callback_logs_in_an_existing_google_account(): void
    {
        $user = User::factory()->create([
            'email' => 'pessoa@example.com',
            'google_id' => 'google-user-123',
        ]);

        $this->mockGoogleUser([
            'id' => 'google-user-123',
            'name' => $user->name,
            'email' => $user->email,
            'verified_email' => true,
        ]);

        $response = $this->get(route('google.callback'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_google_callback_rejects_an_unverified_email(): void
    {
        $this->mockGoogleUser([
            'id' => 'google-user-789',
            'name' => 'Pessoa Não Verificada',
            'email' => 'unverified@example.com',
            'verified_email' => false,
        ]);

        $response = $this->get(route('google.callback'));

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    private function mockGoogleUser(array $attributes): void
    {
        Role::firstOrCreate(['name' => 'USER']);

        $googleUser = (new SocialiteUser)
            ->setRaw($attributes)
            ->map($attributes);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);
    }
}
