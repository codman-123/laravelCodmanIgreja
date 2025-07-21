<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Modulo;
use App\Models\Curso;
use App\Models\Sede;

class ModuloSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = Curso::all();
        $sedes = Sede::all();

        if ($cursos->isEmpty() || $sedes->isEmpty()) {
            $this->command->error('É necessário ter cursos e sedes cadastrados antes de criar os módulos.');
            return;
        }

        $modulos = [
            [
                'nome' => 'J10',
                'descricao' => 'Fundamentos básicos do curso',
                'status' => 'ativo',
                'curso_id' => 1,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'j32',
                'descricao' => 'Conteúdo intermediário do curso',
                'status' => 'ativo',
                'curso_id' =>2,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'j33',
                'descricao' => 'Conteúdo avançado do curso',
                'status' => 'ativo',
                'curso_id' => 2,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'j35',
                'descricao' => 'Conteúdo avançado do curso',
                'status' => 'ativo',
                'curso_id' => 2,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'j36',
                'descricao' => 'Conteúdo avançado do curso',
                'status' => 'ativo',
                'curso_id' =>2,
                'sede_id' => $sedes->first()->id,
            ],
        ];

        foreach ($modulos as $modulo) {
            Modulo::create($modulo);
        }
    }
} 