<?php

namespace Database\Seeders;

use App\Models\Matricula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        Matricula::create([
            'user_id' => 4,
            'data_matricula' => '2025-06-19',
            'status' => 'ativo',
            'turma_id' => 1,
            'sede_id' => 2,

        ]);

    }
}


