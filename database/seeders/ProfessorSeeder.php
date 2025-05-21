<?php

namespace Database\Seeders;

use App\Models\Professor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProfessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Professor::create([
            'nome' => 'Victor',
            'bi' => '123456789LA045',
            'sobrenome' => 'Miguel',
            'email' => 'victormiguel@gmail.com',
            'data_nascimento' => '1995-08-15',
            'telefone' => 923456789,
            'password' => Hash::make('12345678'),
            'tipo' => 'professor',
            'status' => true,
            'sede_id' => 1,
            'nivel_acesso_id' => 3,
        ]);
        Professor::create([
            'nome' => 'Euclides',
            'bi' => '123456789LA033',
            'sobrenome' => 'Costa',
            'email' => 'euclidescosta@gmail.com',
            'data_nascimento' => '1985-08-15',
            'telefone' => 923456776,
            'password' => Hash::make('12345678'),
            'tipo' => 'professor',
            'status' => true,
            'sede_id' => 2,
            'nivel_acesso_id' => 3,
        ]);
        Professor::create([
            'nome' => 'Alvaro',
            'bi' => '123456789LA987',
            'sobrenome' => 'Matias',
            'email' => 'alvaromatias@gmail.com',
            'data_nascimento' => '1975-08-15',
            'telefone' => 923456234,
            'password' => Hash::make('12345678'),
            'tipo' => 'professor',
            'status' => true,
            'sede_id' => 3,
            'nivel_acesso_id' => 3,
        ]);


    }
}
