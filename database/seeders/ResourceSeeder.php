<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Resource;
use Illuminate\Support\Facades\DB;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ["name" => "item.index"],	// 1
            ["name" => "item.create"],	// 2
            ["name" => "item.show"],	// 3
            ["name" => "item.edit"],	// 4
            ["name" => "item.delete"],	// 5
        ];
        DB::table('resources')->insert($data);
    }
}
