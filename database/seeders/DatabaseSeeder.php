<?php

namespace Database\Seeders;

use App\Models\Curso;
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
            MunicipioSeeder::class,
            NivelAcessoSeeeder::class,
            SedeSeeder::class,
            UserSeeder::class,
            CursoSeeder::class,
            ModuloSeeder::class,
            SubmoduloSeeder::class,
        ]);
    }
}
