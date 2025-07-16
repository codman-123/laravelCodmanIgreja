<?php

namespace Database\Seeders;

use App\Models\NivelAcademico;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NivelAcademicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NivelAcademico::create(["nome" => "Ensino Fundamental 1"]);
        NivelAcademico::create(["nome" => "Ensino Fundamental 2"]);
        NivelAcademico::create(["nome" => "Ensino Medio"]);
        NivelAcademico::create(["nome" => "Ensino Superior"]);
    }
}
