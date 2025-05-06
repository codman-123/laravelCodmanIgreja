<?php

namespace Database\Seeders;

use App\Models\Aluno;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AlunoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Aluno::create([
            'name' => 'João',
            's_nome' => 'da',
            'sobrenome' => 'Silva',
            'email' => 'joao.silva@example.com',
            'bi' => '123456789LA045',
            'telefone' => 912345678,
            'status' => false,
            'tipo' => 'regular',
            'data_nascimento' => '2000-05-10',
            'sede_id' => 1,
            'password' => Hash::make('12345678'),
        ]);

        Aluno::create([
            'name' => 'Maria',
            's_nome' => 'de',
            'sobrenome' => 'Souza',
            'email' => 'maria.souza@example.com',
            'bi' => '987654321LA045',
            'telefone' => 902345678,
            'status' => true,
            'tipo' => 'regular',
            'data_nascimento' => '1998-03-15',
            'sede_id' => 1,
            'password' => Hash::make('12345678'),
        ]);
    }
}
