<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ["tipo_id" => 1, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "17-06-2025", "local_achado" => 'Biblioteca', "nome_achador" => 'Eduarda Silva', "funcao_achador" => 'Estudante MEC24'],
            ["tipo_id" => 2, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "19-06-2025", "local_achado" => 'Quadra', "nome_achador" => 'Carlos Alberto', "funcao_achador" => 'Funcionário de atendimento'],
            ["tipo_id" => 3, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "15-06-2025", "local_achado" => 'Laboratório de Informatica', "nome_achador" => 'Maria Oliveira', "funcao_achador" => 'Professora de Matemática'],
            ["tipo_id" => 4, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "14-06-2025", "local_achado" => 'Laboratório de Química', "nome_achador" => 'João Santos', "funcao_achador" => 'Estudante de PROD24'],
            ["tipo_id" => 2, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "20-06-2025", "local_achado" => 'Sala 1', "nome_achador" => 'Ana Costa', "funcao_achador" => 'Funcionária da limpeza'],
            ["tipo_id" => 3, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "01-06-2025", "local_achado" => 'Sala de música', "nome_achador" => 'Pedro Almeida', "funcao_achador" => 'Estudante de INFO26'],
            ["tipo_id" => 4, "nome" => '', "descricao" => '', "status" => true, "data_cadastro" => "19-06-2025", "local_achado" => 'Auditório', "nome_achador" => 'Carla Rodrigues', "funcao_achador" => 'Funcionária de atendimento'],
        ];

        DB::table('item')->insert($data);

    }
}
