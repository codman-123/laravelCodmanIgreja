<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NivelAcesso;

class NivelAcessoSeeder extends Seeder
{
    public function run(): void
    {
        $niveis = [
            ['nome' => 'administrador'],
            ['nome' => 'secretario'],
            ['nome' => 'professor'],
            ['nome' => 'aluno'],

        ];

        foreach ($niveis as $nivel) {
            NivelAcesso::create($nivel);
        }
    }
}
