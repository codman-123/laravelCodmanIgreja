<?php

namespace Database\Seeders;

use App\Models\Curso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Curso::create([
            'nome' => 'Engenharia de Software',
            'descricao' => 'Curso de Engenharia de Software',
            'duracao' => '3 Meses',
            'horario_inicio' => '08:00',
            'horario_fim' => '17:00',
            'status' => true,
            'sede_id' => 1,
        ]);
        Curso::create([
            'nome' => 'Gestão de Sistemas de Informação',
            'descricao' => 'Curso de Gestão de Sistemas de Informação',
            'duracao' => '3 Meses',
            'horario_inicio' => '08:00',
            'horario_fim' => '17:00',
            'status' => true,
            'sede_id' => 2,
        ]);
        Curso::create([
            'nome' => 'Ciência da Computação',
            'descricao' => 'Curso de Ciência da Computação',
            'duracao' => '3 Meses',
            'horario_inicio' => '08:00',
            'horario_fim' => '17:00',
            'status' => true,
            'sede_id' => 3,
        ]);

    }
}
