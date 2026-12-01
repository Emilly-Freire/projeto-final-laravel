<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\TipoItem;
use App\Models\User;
use App\Models\Role;
use App\Models\Resource;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(TipoItemSeeder::class);
        $this->call(ItemSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(ResourceSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(AdminUserSeeder::class);
        $this->call(EntregaSeeder::class);
    }
}
