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
                'nome' => 'Módulo Básico',
                'descricao' => 'Fundamentos básicos do curso',
                'status' => 'ativo',
                'curso_id' => $cursos->first()->id,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'Módulo Intermediário',
                'descricao' => 'Conteúdo intermediário do curso',
                'status' => 'ativo',
                'curso_id' => $cursos->first()->id,
                'sede_id' => $sedes->first()->id,
            ],
            [
                'nome' => 'Módulo Avançado',
                'descricao' => 'Conteúdo avançado do curso',
                'status' => 'ativo',
                'curso_id' => $cursos->first()->id,
                'sede_id' => $sedes->first()->id,
            ],
        ];

        foreach ($modulos as $modulo) {
            Modulo::create($modulo);
        }
    }
} 