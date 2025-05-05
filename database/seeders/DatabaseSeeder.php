<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProvinciaSeeder::class,
            StatusSeeder::class,
            MunicipioSeeder::class
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        DB::table('niveis_acesso')->insert([
            ['nome' => 'presidente'],
            ['nome' => 'secretario'],
            ['nome' => 'professor'],
            ['nome' => 'usuario'],
        ]);

        DB::table('users')->insert([
            'nome_completo' => 'admin',
            'email' => 'admin@gmail.com',
            'telefone' => '987654321',
            'bi' => '1234567890',
            'endereco' => 'Rangel',
            'status' => 'ativo',  // Supondo que 'status' seja ativo ou inativo
            'tipo' => 'admin',  // Exemplo de tipo, se você tiver diferentes tipos de usuários
            'nascimento' => '1985-06-15',  // Data de nascimento fictícia
            'sede_id' => 1,  // Supondo que a sede tenha o ID 1
            'nivel_acesso_id' => 1,  // O nível de acesso 'presidente', com ID 1
            'password' => Hash::make('password123'),  // Senha fictícia criptografada
        ]);

        DB::table('professors')->insert([
            'nome' => 'Edvaldo Silva',
            'email' => 'carlos@gmail.com',
            'telefone' => '998877665',
            'bi' => '2345678901',
            'status' => 'ativo',
            'tipo' => 'usuario',
            'data_nascimento' => '1990-04-20',
            'sede_id' => 1,
            'nivel_acesso_id' => 2,  // 'professor'
            'password' => Hash::make('senha123'),
        ]);

        DB::table('alunos')->insert([
            'nome' => 'Carlos Silva',
            'email' => 'carlos@gmail.com',
            'telefone' => '998877665',
            'bi' => '2345678901',
            'status' => 'ativo',
            'tipo' => 'usuario',
            'data_nascimento' => '1990-04-20',
            'sede_id' => 1,
            'password' => Hash::make('senha123'),
        ]);


    }
}
