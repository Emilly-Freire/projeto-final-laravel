<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
<<<<<<< HEAD:backend/app/Http/Controllers/Auth/RegisteredUserController.php
=======
use App\Http\Controllers\PermissionController;
>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77:app/Http/Controllers/Auth/RegisteredUserController.php
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
<<<<<<< HEAD:backend/app/Http/Controllers/Auth/RegisteredUserController.php
            'role_id' => Role::query()->firstOrCreate(['name' => 'USER'])->id,
=======
            'role_id' => Role::firstOrCreate(['name' => 'USER'])->id,
>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77:app/Http/Controllers/Auth/RegisteredUserController.php
        ]);

        event(new Registered($user));

        Auth::login($user);
        PermissionController::loadPermissions($user->role_id);

        return redirect(route('home', absolute: false));
    }
}
