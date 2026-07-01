<?php

namespace Database\Seeders;

use App\Models\Entrega;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntregaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ["item_id" => 1, "nome_retirante" => 'Renata', "documento_retirante" => '03216549879', "data_retirada" => "17-06-2025", "funcao_retirante" => 'Estudante MEC23', "observacao" => 'Entrega do caderno'],
            ["item_id" => 2, "nome_retirante" => 'Carlos', "documento_retirante" => '03216549879', "data_retirada" => "19-06-2025", "funcao_retirante" => 'Funcionário Administração', "observacao" => 'Entrega da carteira'],
            ["item_id" => 3, "nome_retirante" => 'Maria', "documento_retirante" => '03216549879', "data_retirada" => "15-06-2025", "funcao_retirante" => 'Professora de Física', "observacao" => 'Entrega da chave'],
            ["item_id" => 4, "nome_retirante" => 'João', "documento_retirante" => '03216549879', "data_retirada" => "14-06-2025", "funcao_retirante" => 'Estudante INFO24', "observacao" => 'Entrega dos óculos'],
        ];

        DB::table('entregas')->insert($data);
    }
}
