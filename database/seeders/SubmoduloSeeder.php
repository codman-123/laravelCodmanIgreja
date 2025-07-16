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
            'nome' => 'Juventude A',
            'descricao' => 'Dos 5 aos 8 anos',
            'status' => 'ativo',
            'modulo_id' => 1,
            'sede_id' => 1,
        ]);

        SubModulo::create([
            'nome' => 'Juventude B',
            'descricao' => 'Dos 9 aos 12 anos',
            'status' => 'ativo',
            'modulo_id' => 1,
            'sede_id' => 1,
        ]);
        SubModulo::create([
            'nome' => 'Manutenção A',
            'descricao' => 'Dos 13 aos 19 anos',
            'status' => 'ativo',
            'modulo_id' => 2,
            'sede_id' => 2,
        ]);
        SubModulo::create([
            'nome' => 'Manutenção B',
            'descricao' => 'Dos 20 aos 26 anos',
            'status' => 'ativo',
            'modulo_id' => 3,
            'sede_id' => 2,
        ]);
        SubModulo::create([
            'nome' => 'Manutenção C',
            'descricao' => 'Dos 26 aos 33 anos',
            'status' => 'ativo',
            'modulo_id' => 4,
            'sede_id' => 2,
        ]);
         SubModulo::create([
            'nome' => 'Manutenção D',
            'descricao' => 'Dos 33 aos 50 anos',
            'status' => 'ativo',
            'modulo_id' => 4,
            'sede_id' => 2,
        ]);

    }
}


