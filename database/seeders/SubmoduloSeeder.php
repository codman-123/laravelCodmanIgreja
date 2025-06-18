<?php

namespace Database\Seeders;

use App\Models\SubModulo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubmoduloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubModulo::create([
            'nome' => 'Introdução',
            'descricao' => 'Introdução aos conceitos básicos',
            'status' => 'inativo',
            'modulo_id' => 1,
            'sede_id' => 1,
        ]);

        SubModulo::create([
            'nome' => 'Conceitos Fundamentais',
            'descricao' => 'Conceitos fundamentais do módulo',
            'status' => 'ativo',
            'modulo_id' => 1,
            'sede_id' => 1,
        ]);

        SubModulo::create([
            'nome' => 'Aplicações Práticas',
            'descricao' => 'Aplicações práticas dos conceitos',
            'status' => 'ativo',
            'modulo_id' => 1,
            'sede_id' => 1,
        ]);
    }
}


