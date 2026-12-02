<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PermissionController;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        PermissionController::loadPermissions(Auth::user()->role_id);
        // dd(session('user_permissions'));

        return redirect()->intended(route('home', absolute: false));
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $redirectUrl = config('services.google.redirect')
            ?: $request->getSchemeAndHttpHost().'/auth/google/callback';

        return Socialite::driver('google')
            ->redirectUrl($redirectUrl)
            ->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $frontendUrl = rtrim((string) config('services.frontend.url'), '/');

        if ($request->filled('error')) {
            return redirect()->away($frontendUrl.'/?auth_error=cancelled');
        }

        $googleUser = Socialite::driver('google')->user();
        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $emailIsVerified = filter_var(
            $googleUser->user['verified_email'] ?? $googleUser->user['email_verified'] ?? false,
            FILTER_VALIDATE_BOOLEAN,
        );

        if (! $email || ! $googleId || ! $emailIsVerified) {
            return redirect()->away($frontendUrl.'/?auth_error=unverified_email');
        }

        $user = User::query()->where('google_id', $googleId)->first();

        if (! $user && User::query()->where('email', $email)->exists()) {
            return redirect()->away($frontendUrl.'/?auth_error=account_conflict');
        }

        if (! $user) {
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(40)),
                'google_id' => $googleId,
                'role_id' => Role::query()->firstOrCreate(['name' => 'USER'])->id,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        PermissionController::loadPermissions($user->role_id);

        return redirect()->away($frontendUrl);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
