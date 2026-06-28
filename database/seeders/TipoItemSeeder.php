<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\TipoItem;
use Illuminate\Support\Facades\DB;

class TipoItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ["nome" => 'Caderno'], //1
            ["nome" => 'Carteira'], //2 
            ["nome" => 'Chave'], //3
            ["nome" => 'Óculos'], //4
            ["nome" => 'Bolsa'], //5
            ["nome" => 'Celular'], //6
            ["nome" => 'Outros'], //7
        ];

        DB::table('tipo_item')->insert($data);
    }
}
