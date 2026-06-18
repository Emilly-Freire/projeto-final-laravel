<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::factory()->create([
            'tipo_id' => 1,
            'nome' => '',
            'descricao' => '',
            'status' => true,
            'data_cadastro' => 15-12-2025,
            'local_achado' => '',
            'nome_achador' => '',
        ]);

        /*TipoItem::factory()->create([
            'nome' => 'Caderno',
        ]);*/
    }
}
