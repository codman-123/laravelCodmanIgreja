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
            'name' => 'Esmael',
            'sobrenome' => 'Andrade',
            'bi' => '987654321LA032',
            'data_nascimento' => '2005-03-19',
            'genero' => 'Masculino',
            'municipio_id' => 1,
            'telefone' => '923456789',
            'nivel_acesso_id' => 1,
            'sede_id' => 1,
            'email' => 'esmaelvascoa5@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('1234567890'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
            'nivel_academico_id' => null,
        ]);

        User::create([
            'name' => 'Begave',
            'sobrenome' => 'Da Silva',
            'bi' => '987650321LA032',
            'data_nascimento' => '2004-05-20',
            'genero' => 'Masculino',
            'municipio_id' => 3,
            'sede_id' =>2,
            'telefone' => '923456789',
            'nivel_acesso_id' => 2,
            'email' => 'begavedasilva@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('1234567890'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
            'nivel_academico_id' => null,
        ]);

        User::create([
            'name' => 'Keith',
            'sobrenome' => 'Smith',
            'bi' => '987654321LA012',
            'data_nascimento' => '1995-08-15',
            'genero' => 'Masculino',
            'municipio_id' => 2,
            'telefone' => '922877317',
            'nivel_acesso_id' => 3,
            'sede_id' =>2,
            'email' => 'keitesmith@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('1234567890'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
            'nivel_academico_id' => null,
        ]);
        User::create([
            'name' => 'morgado',
            'sobrenome' => 'Andrade',
            'bi' => '987654321LA014',
            'data_nascimento' => '2005-11-16',
            'genero' => 'Feminino',
            'municipio_id' => 2,
            'telefone' => '934211008',
            'nivel_acesso_id' => 4,
            'sede_id' =>2,
            'email' => 'morgadobento5@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('1234567890'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
            'nivel_academico_id' => null,
        ]);
    }
}
