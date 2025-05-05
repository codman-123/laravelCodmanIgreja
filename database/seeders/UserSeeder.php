<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nome' => 'Maria Fernandes',
            'email' => 'maria.fernandes@example.com',
            'telefone' => '+244923456789',
            'bi' => '987654321LA032',
            'status' => 'ativo',
            'tipo' => 'admin',
            'data_nascimento' => '1995-08-15',
            'sede_id' => 1,
            'nivel_acesso_id' => 1,
            'password' => Hash::make('senha_super_segura456'), // sempre usar bcrypt para senhas
        ]);
        
        User::create([
            'nome' => 'Maria Fernandes',
            'email' => 'mara.fernandes@example.com',
            'telefone' => '923456789',
            'bi' => '987650321LA032',
            'status' => 'ativo',
            'tipo' => 'admin',
            'data_nascimento' => '1995-08-15',
            'sede_id' => 1,
            'nivel_acesso_id' => 3, 
            'password' => Hash::make('12345678'), // sempre usar bcrypt para senhas
        ]);
        User::create([
            'nome' => 'Maria Fernandes',
            'email' => 'mari.fernandes@example.com',
            'telefone' => '924456789',
            'bi' => '987654321LA012',
            'status' => 'ativo',
            'tipo' => 'admin',
            'data_nascimento' => '1995-08-15',
            'sede_id' => 1,
            'nivel_acesso_id' => 2,
            'password' => Hash::make('12345678'), // sempre usar bcrypt para senhas
        ]);
    }
}
