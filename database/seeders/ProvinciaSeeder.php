<?php

namespace Database\Seeders;

use App\Models\Provincia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Provincia::create([ "nome"  => "Luanda" ]);
        Provincia::create([ "nome"  => "Benguela" ]);
        Provincia::create([ "nome"  => "Malanje" ]);
        Provincia::create([ "nome"  => "Cuanza Norte" ]);
        Provincia::create([ "nome"  => "Cuanza Sul" ]);
        Provincia::create([ "nome"  => "Namibe" ]);
    }
}
