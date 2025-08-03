<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;
use App\Models\Sede;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sedes = Sede::all();

        if ($sedes->isEmpty()) {
            $this->command->error('É necessário ter sedes cadastradas antes de criar os cursos.');
            return;
        }

        $cursos = [
            [
                'nome' => 'Fortalecimento',
                'capa' => 'cursos/capas/404 error with person looking for-amico.png',
                'descricao' => 'Curso introdutório livros',
                'horario_inicio' => '08:00:00',
                'horario_fim' => '12:00:00',
                'duracao' => '4 meses',
                'sede_id' => $sedes->first()->id,
                'status' => 'ativo',
            ],
            [
                'nome' => 'Manutenção',
                'capa' => 'cursos/capas/404 error with person looking for-amico.png',
                'descricao' => 'Curso completo de teologia',
                'horario_inicio' => '14:00:00',
                'horario_fim' => '18:00:00',
                'duracao' => '6 meses',
                'sede_id' => $sedes->first()->id,
                'status' => 'ativo',
            ],
           
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }
    }
}
