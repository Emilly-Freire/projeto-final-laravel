<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PermissionController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        /** @var GoogleUser $googleUser */
        $googleUser = Socialite::driver('google')->user();
        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $emailIsVerified = filter_var(
            $googleUser->user['verified_email'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        if (! $email || ! $googleId || ! $emailIsVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Não foi possível confirmar seu e-mail pelo Google.',
            ]);
        }

        $user = User::where('google_id', $googleId)->first();

        if (! $user && User::where('email', $email)->exists()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Já existe uma conta com este e-mail. Entre com e-mail e senha.',
            ]);
        }

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(40)),
                'google_id' => $googleId,
                'role_id' => Role::firstOrCreate(['name' => 'USER'])->id,
            ]);
        }

        Auth::login($user);
        request()->session()->regenerate();
        PermissionController::loadPermissions($user->role_id);

        return redirect()->intended(route('home', absolute: false));
    }
}
