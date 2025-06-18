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
            'status' => 'inativo',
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

    }
}


