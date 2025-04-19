<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provincia;

class ProvinciaSeeder extends Seeder
{
    public function run()
    {
        $provincias = [
            ['nome' => 'Bengo', 'sigla' => 'BGO'],
            ['nome' => 'Benguela', 'sigla' => 'BGL'],
            ['nome' => 'Bié', 'sigla' => 'BIE'],
            ['nome' => 'Cabinda', 'sigla' => 'CAB'],
            ['nome' => 'Cuando', 'sigla' => 'CUA'],
            ['nome' => 'Cubango', 'sigla' => 'CUB'],
            ['nome' => 'Cuanza Norte', 'sigla' => 'CNO'],
            ['nome' => 'Cuanza Sul', 'sigla' => 'CSU'],
            ['nome' => 'Cunene', 'sigla' => 'CUN'],
            ['nome' => 'Huambo', 'sigla' => 'HUA'],
            ['nome' => 'Huíla', 'sigla' => 'HUI'],
            ['nome' => 'Icolo e Bengo', 'sigla' => 'ICB'],
            ['nome' => 'Luanda', 'sigla' => 'LUA'],
            ['nome' => 'Lunda Norte', 'sigla' => 'LNO'],
            ['nome' => 'Lunda Sul', 'sigla' => 'LSU'],
            ['nome' => 'Malanje', 'sigla' => 'MAL'],
            ['nome' => 'Moxico', 'sigla' => 'MOX'],
            ['nome' => 'Moxico Leste', 'sigla' => 'MLE'],
            ['nome' => 'Namibe', 'sigla' => 'NAM'],
            ['nome' => 'Uíge', 'sigla' => 'UIG'],
            ['nome' => 'Zaire', 'sigla' => 'ZAI'],
        ];

        foreach ($provincias as $provincia) {
            Provincia::create($provincia);
        }
    }
}
