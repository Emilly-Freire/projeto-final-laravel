<?php

namespace Tests\Feature\Auth;

use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Mockery;
use Tests\TestCase;

class GoogleLoginRedirectTest extends TestCase
{
    public function test_google_redirect_uses_the_callback_url_when_not_configured(): void
    {
        config(['services.google.redirect' => null]);

        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('redirectUrl')
            ->once()
            ->with('http://localhost:8000/auth/google/callback')
            ->andReturnSelf();
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(new RedirectResponse('https://accounts.google.com/'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get('http://localhost:8000/auth/google')
            ->assertRedirect('https://accounts.google.com/');
    }
}
