<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Municipio;
use App\Models\Provincia;

class MunicipioSeeder extends Seeder
{
    public function run()
    {
        $municipios = [
            // Província: Luanda
            ['nome' => 'Belas', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Cacuaco', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Camama', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Cazenga', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Hoji-ya-Henda', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Ingombota', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Kilamba', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Kilamba Kiaxi', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Maianga', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Mulenvos', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Mussulo', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Rangel', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Samba', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Sambizanga', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Talatona', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],
            ['nome' => 'Viana', 'provincia_id' => Provincia::where('nome', 'Luanda')->first()->id],

            // Província: Benguela
            ['nome' => 'Benguela', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Lobito', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Bocoio', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Balombo', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],

            // Província: Huambo
            ['nome' => 'Huambo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Caála', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Ekunha', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],

            // Província: Icolo e Bengo
            ['nome' => 'Catete', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Bengo', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],

            // Província: Moxico Leste
            ['nome' => 'Cazombo', 'provincia_id' => Provincia::where('nome', 'Moxico Leste')->first()->id],

            // Província: Cuando
            ['nome' => 'Mavinga', 'provincia_id' => Provincia::where('nome', 'Cuando')->first()->id],
        ];

        foreach ($municipios as $municipio) {
            Municipio::create($municipio);
        }
    }
}
