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
            'nome' => 'João da Silva',
            'email' => 'joao.silva@example.com',
            'telefone' => '912345678',
            'bi' => '123456789LA045',
            'status' => 'ativo',
            'tipo' => 'regular',
            'data_nascimento' => '2000-05-10',
            'sede_id' => 1,
            'password' => Hash::make('12345678'), 
        ]);
        
        Aluno::create([
            'nome' => 'João da Silva',
            'email' => 'eddf.silva@example.com',
            'telefone' => '902345678',
            'bi' => '123406789LA045',
            'status' => 'ativo',
            'tipo' => 'regular',
            'data_nascimento' => '2000-05-10',
            'sede_id' => 1,
            'password' => Hash::make('12345678'), 
        ]);
    }
}
