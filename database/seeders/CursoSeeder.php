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
                'nome' => 'Curso de Informática Básica',
                'descricao' => 'Curso introdutório de informática para iniciantes',
                'horario_inicio' => '08:00:00',
                'horario_fim' => '12:00:00',
                'duracao' => '4 meses',
                'sede_id' => $sedes->first()->id,
                'status' => 'ativo',
            ],
            [
                'nome' => 'Curso de Programação Web',
                'descricao' => 'Curso completo de desenvolvimento web',
                'horario_inicio' => '14:00:00',
                'horario_fim' => '18:00:00',
                'duracao' => '6 meses',
                'sede_id' => $sedes->first()->id,
                'status' => 'ativo',
            ],
            [
                'nome' => 'Curso de Design Gráfico',
                'descricao' => 'Curso de design gráfico e edição de imagens',
                'horario_inicio' => '19:00:00',
                'horario_fim' => '22:00:00',
                'duracao' => '5 meses',
                'sede_id' => $sedes->first()->id,
                'status' => 'ativo',
            ],
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }
    }
}
