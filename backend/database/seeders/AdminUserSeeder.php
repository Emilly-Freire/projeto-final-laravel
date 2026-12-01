<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');

        if (!$email) {
            return;
        }

        $user = User::query()->where('email', $email)->first();

        if (!$user) {
            throw new RuntimeException(
                'ADMIN_EMAIL does not match an existing user. Register the account first, then run this seeder.',
            );
        }

        $user->role()->associate(Role::query()->firstOrCreate(['name' => 'ADMIN']));
        $user->save();
    }
}
