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
            'name' => 'Maria',
            's_nome' => 'de',
            'sobrenome' => 'Fernandes',
            'email' => 'maria.fernandes@example.com',
            'bi' => '987654321LA032',
            'nascimento' => '1995-08-15',
            'endereco' => 'Rua Central, 456, Luanda',
            'telefone' => 923456789,
            'status' => true,
            'tipo' => 'admin',
            'sede_id' => 1,
            'nivel_acesso_id' => 1,
            'password' => Hash::make('senha_super_segura456'),
        ]);

        User::create([
            'name' => 'Mara',
            's_nome' => 'de',
            'sobrenome' => 'Fernandes',
            'email' => 'mara.fernandes@example.com',
            'bi' => '987650321LA032',
            'nascimento' => '1995-08-15',
            'endereco' => 'Avenida Principal, 789, Luanda',
            'telefone' => 923456789,
            'status' => true,
            'tipo' => 'admin',
            'sede_id' => 1,
            'nivel_acesso_id' => 3,
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Mari',
            's_nome' => 'de',
            'sobrenome' => 'Fernandes',
            'email' => 'mari.fernandes@example.com',
            'bi' => '987654321LA012',
            'nascimento' => '1995-08-15',
            'endereco' => 'Rua Secundária, 101, Luanda',
            'telefone' => 924456789,
            'status' => true,
            'tipo' => 'admin',
            'sede_id' => 1,
            'nivel_acesso_id' => 2, 
            'password' => Hash::make('12345678'),
        ]);
    }
}
