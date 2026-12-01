<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resources = [
            'item.index',
            'item.create',
            'item.show',
            'item.edit',
            'item.delete',
            'itemAchado.index',
            'itemAchado.edit',
            'itemAchado.show',
            'entrega.index',
            'entrega.create',
            'entrega.show',
            'entrega.edit',
            'entrega.delete',
        ];

        $userResources = [
            'item.index',
            'item.create',
            'item.show',
            'itemAchado.index',
            'itemAchado.show',
        ];

        $adminRoleId = Role::where('name', 'ADMIN')->firstOrFail()->id;
        $userRoleId = Role::where('name', 'USER')->firstOrFail()->id;

        foreach (Resource::whereIn('name', $resources)->get() as $resource) {
            DB::table('permissions')->updateOrInsert(
                ['role_id' => $adminRoleId, 'resource_id' => $resource->id],
                ['permission' => true]
            );
        }

        foreach (Resource::whereIn('name', $userResources)->get() as $resource) {
            DB::table('permissions')->updateOrInsert(
                ['role_id' => $userRoleId, 'resource_id' => $resource->id],
                ['permission' => true]
            );
        }
    }
}
