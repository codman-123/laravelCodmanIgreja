<?php

namespace Database\Seeders;

use App\Models\Sede;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SedeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sede::create([
            'nome' => 'Sede Central',
            'data_fundacao' => '2010-01-15',
            'telefone' => '923456789',
            'email' => 'sede.central@example.com',
            'capacidade_de_alunos' => 200,
            'tipo_de_sede' => 'principal',
            'provincia_id' => 1,
            'status' => 'ativo',
            'user_id' => 1,
        ]);

        Sede::create([
            'nome' => 'Sede Norte',
            'data_fundacao' => '2015-06-20',
            'telefone' => '924567890',
            'email' => 'sede.norte@example.com',
            'capacidade_de_alunos' => 150,
            'tipo_de_sede' => 'secundária',
            'provincia_id' => 1,
            'status' => 'inativo',
            'user_id' => 2,
        ]);

        Sede::create([
            'nome' => 'Sede Sul',
            'data_fundacao' => '2018-03-10',
            'telefone' => '925678901',
            'email' => 'sede.sul@example.com',
            'capacidade_de_alunos' => 100,
            'tipo_de_sede' => 'secundária',
            'provincia_id' => 2,
            'status' => 'ativo',
            'user_id' => 3,
        ]);
    }
}
