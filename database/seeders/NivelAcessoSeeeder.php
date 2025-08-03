<?php

namespace Database\Seeders;

use App\Models\NivelAcesso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NivelAcessoSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NivelAcesso::create(["nome" => "Presidente"]);
        NivelAcesso::create(["nome" => "Secretário"]);
        NivelAcesso::create(["nome" => "Formador"]);
        NivelAcesso::create(["nome" => "Aluno"]);
        
        NivelAcesso::create(["nome" => "Membro"]);
    }
}
