<?php

namespace Database\Seeders;

use App\Models\Role;
<<<<<<< HEAD:backend/database/seeders/RoleSeeder.php
=======
use Illuminate\Database\Seeder;

>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77:database/seeders/RoleSeeder.php
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
<<<<<<< HEAD:backend/database/seeders/RoleSeeder.php
        Role::query()->firstOrCreate(['name' => 'ADMIN']);
        Role::query()->firstOrCreate(['name' => 'USER']);
=======
        Role::firstOrCreate(['name' => 'ADMIN']);
        Role::firstOrCreate(['name' => 'USER']);
>>>>>>> f3e50c06230944976804a9a5f501a905e1c4bd77:database/seeders/RoleSeeder.php
    }
}
