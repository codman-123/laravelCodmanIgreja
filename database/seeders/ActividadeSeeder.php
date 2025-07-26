<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Actividade;

class ActividadeSeeder extends Seeder
{
    public function run(): void
    {
        Actividade::create([
            'nome' => 'Palestra Motivacional',
            'descricao' => 'Atividade de palestra para alunos e professores.',
            'sede_id' => 2,
            'status' => true,
            'data_inicio' => '2025-07-10',
            'data_fim' => '2025-07-10',
            'horario_inicio' => '09:00:00',
            'horario_fim' => '12:00:00',
        ]);
        Actividade::create([
            'nome' => 'Oficina de Robótica',
            'descricao' => 'Oficina prática de robótica para alunos.',
            'sede_id' => 2,
            'status' => true,
            'data_inicio' => '2025-07-15',
            'data_fim' => '2025-07-15',
            'horario_inicio' => '14:00:00',
            'horario_fim' => '17:00:00',
        ]);
    }
} 