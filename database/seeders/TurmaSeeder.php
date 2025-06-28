<?php

namespace Database\Seeders;

use App\Models\Turma;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TurmaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Turma::create([
            'nome' => 'B1',
            'capacidade' => 200,
            'data_inicio'=>'2025-06-19',
            'data_fim'=>'2025-06-19',
            'horario_inicio'=>'11:54:00',
            'horario_fim'=>'12:54:00',
            'user_id' => 3,
            'status' => 'ativo',
            'sede_id' => 2,
            'submodulo_id' => 2,

        ]);

    }
}


