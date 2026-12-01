<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PermissionController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $redirectUrl = config('services.google.redirect')
            ?: $request->getSchemeAndHttpHost().'/auth/google/callback';

        return Socialite::driver('google')
            ->redirectUrl($redirectUrl)
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $frontendUrl = rtrim((string) config('services.frontend.url'), '/');

        if ($request->filled('error')) {
            return redirect()->away($frontendUrl.'/?auth_error=cancelled');
        }

        $googleUser = Socialite::driver('google')->user();
        $email = $googleUser->getEmail();
        $emailIsVerified = filter_var(
            $googleUser->user['email_verified'] ?? false,
            FILTER_VALIDATE_BOOLEAN,
        );

        if (!$email || !$emailIsVerified) {
            return redirect()->away($frontendUrl.'/?auth_error=unverified_email');
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first()
            ?? User::query()->where('email', $email)->first();

        if ($user && $user->google_id && $user->google_id !== $googleUser->getId()) {
            return redirect()->away($frontendUrl.'/?auth_error=account_conflict');
        }

        if (!$user) {
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: $email,
                'email' => $email,
                'password' => Str::random(64),
                'google_id' => $googleUser->getId(),
                'role_id' => Role::query()->firstOrCreate(['name' => 'USER'])->id,
                'email_verified_at' => now(),
            ]);
        } elseif (!$user->google_id) {
            $user->google_id = $googleUser->getId();
            $user->email_verified_at ??= now();
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        PermissionController::loadPermissions($user->role_id);

        return redirect()->away($frontendUrl);
    }
}
