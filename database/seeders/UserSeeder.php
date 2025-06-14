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
            'name' => 'Maria de Fernandes',
            'sobrenome' => 'Fernandes',
            'bi' => '987654321LA032',
            'data_nasciamento' => '1995-08-15',
            'genero' => 'Feminino',
            'municipio_id' => 1,
            'telefone' => '923456789',
            'nivel_acesso_id' => 1,
            'email' => 'mariafernandes@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('1234567890'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
        ]);

        User::create([
            'name' => 'Mara de Fernandes',
            'sobrenome' => 'Fernandes',
            'bi' => '987650321LA032',
            'data_nasciamento' => '1995-08-15',
            'genero' => 'Feminino',
            'municipio_id' => 3,
            'telefone' => '923456789',
            'nivel_acesso_id' => 3,
            'email' => 'mara.fernandes@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
        ]);

        User::create([
            'name' => 'Mari de Fernandes',
            'sobrenome' => 'Fernandes',
            'bi' => '987654321LA012',
            'data_nasciamento' => '1995-08-15',
            'genero' => 'Feminino',
            'municipio_id' => 2,
            'telefone' => '924456789',
            'nivel_acesso_id' => 4,
            'email' => 'mari.fernandes@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
            'status' => 'ativo',
            'foto_perfil' => null,
            'remember_token' => null,
        ]);
    }
}
