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
            'nome' => 'Siloé(Mãe)',
            'data_fundacao' => '2010-01-15',
            'telefone' => '923456789',
            'email' => 'siloé@gmail.com',
            'capacidade_de_alunos' => 200,
            'tipo_de_sede' => 'principal',
            'provincia_id' => 13,
            'status' => 'ativo',
        ]);

        Sede::create([
            'nome' => 'Nova Jerusalém',
            'data_fundacao' => '2015-06-20',
            'telefone' => '924567890',
            'email' => 'novajerusalem@gmail.com',
            'capacidade_de_alunos' => 150,
            'tipo_de_sede' => 'secundária',
            'provincia_id' => 13,
            'status' => 'ativo',
        ]);

        Sede::create([
            'nome' => 'Filhão Lobito',
            'data_fundacao' => '2018-03-10',
            'telefone' => '925678901',
            'email' => 'filhaosul@example.com',
            'capacidade_de_alunos' => 100,
            'tipo_de_sede' => 'secundária',
            'provincia_id' => 2,
            'status' => 'ativo',
        ]);
    }
}
