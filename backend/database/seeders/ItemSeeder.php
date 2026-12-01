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
            ["foto" => "imagens/1XJDdyaSA81AkEJQQeYWGKslUunMmSgSZa4ihzsJ.jpg", "tipo_id" => 1, "nome" => '', "descricao" => 'Caderno', "status" => false, "data_cadastro" => "2025-06-16", "local_achado" => 'Biblioteca', "nome_achador" => 'Eduarda Silva', "funcao_achador" => 'Estudante MEC24'],
            ["foto" => "imagens/gj2LDPeNq2cWNfW5g8bobb1eVPBPYDGVenOJPRU8.webp", "tipo_id" => 2, "nome" => '', "descricao" => 'Carteira', "status" => false, "data_cadastro" => "2025-06-15", "local_achado" => 'Quadra', "nome_achador" => 'Carlos Alberto', "funcao_achador" => 'Funcionário de atendimento'],
            ["foto" => "imagens/nAIH71eOG8C5YU4ABeM8A03mqzD30wjfjq89ZKls.webp", "tipo_id" => 3, "nome" => '', "descricao" => 'Chave', "status" => false, "data_cadastro" => "2025-06-15", "local_achado" => 'Laboratório de Informatica', "nome_achador" => 'Maria Oliveira', "funcao_achador" => 'Professora de Matemática'],
            ["foto" => "imagens/BT8TDtqMPSrWMQFnhWhrMkyybU29KGpnHkzZ8Tsa.jpg", "tipo_id" => 4, "nome" => '', "descricao" => 'Óculos', "status" => false, "data_cadastro" => "2025-06-14", "local_achado" => 'Laboratório de Química', "nome_achador" => 'João Santos', "funcao_achador" => 'Estudante de PROD24'],
            ["foto" => "imagens/ppFakjSc1Rr3C65YFGtrbsg7f5vF71g98bC315vy.png", "tipo_id" => 4, "nome" => '', "descricao" => 'Óculos', "status" => true, "data_cadastro" => "2025-06-14", "local_achado" => 'Laboratório de Química', "nome_achador" => 'Laura Mendes', "funcao_achador" => 'Estudante de MAMB26'],

        ];
        DB::table('item')->insert($data);

    }
}
