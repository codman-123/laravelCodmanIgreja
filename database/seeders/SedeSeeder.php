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
        //

        Sede::create([
            'nome' => 'Sede Central',
            'telefone' => '923456789',
            'email' => 'sede.central@example.com',
            'data_fundacao' => '2010-01-15',
            'capacidade_de_alunos' => '200',
            'provincia_id' => 1, 
            'status' => true,
            'tipo' => 'principal',
        ]);

        Sede::create([
            'nome' => 'Sede Norte',
            'telefone' => '924567890',
            'email' => 'sede.norte@example.com',
            'data_fundacao' => '2015-06-20',
            'capacidade_de_alunos' => '150',
            'provincia_id' => 1, // Mesma província, mas nome diferente
            'status' => false,
            'tipo' => 'secundária',
        ]);

        Sede::create([
            'nome' => 'Sede Sul',
            'telefone' => '925678901',
            'email' => 'sede.sul@example.com',
            'data_fundacao' => '2018-03-10',
            'capacidade_de_alunos' => '100',
            'provincia_id' => 2, // Diferente província
            'status' => true,
            'tipo' => 'secundária',
        ]);
    }
}
