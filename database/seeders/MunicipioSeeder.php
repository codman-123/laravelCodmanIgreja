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
            ['nome' => 'Catumbela', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Baía Farta', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Balombo', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Bocoio', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Cubal', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Caimbambo', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],
            ['nome' => 'Ganda', 'provincia_id' => Provincia::where('nome', 'Benguela')->first()->id],


            // Província: Huambo
            ['nome' => 'Huambo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Caála', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Ecunha', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Londuimbali', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Bailundo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Cachiungo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Longonjo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Mungo', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Tchicala Tcholohanga', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],
            ['nome' => 'Tchindjenje', 'provincia_id' => Provincia::where('nome', 'Huambo')->first()->id],


            // Província: Icolo e Bengo
            ['nome' => 'Bom Jesus', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Cabiri', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Cabo Ledo', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Calumbo', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Catete', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Quiçama', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],
            ['nome' => 'Sequele', 'provincia_id' => Provincia::where('nome', 'Icolo e Bengo')->first()->id],

            // Província: Moxico Leste
            ['nome' => 'Cazombo', 'provincia_id' => Provincia::where('nome', 'Moxico Leste')->first()->id],
            ['nome' => 'Lumbala Nguimbo', 'provincia_id' => Provincia::where('nome', 'Moxico Leste')->first()->id],
            ['nome' => 'Lucusse', 'provincia_id' => Provincia::where('nome', 'Moxico Leste')->first()->id],
            ['nome' => 'Bundas', 'provincia_id' => Provincia::where('nome', 'Moxico Leste')->first()->id],

            // Província: Cuando
            ['nome' => 'Mavinga', 'provincia_id' => Provincia::where('nome', 'Cuando')->first()->id],
            ['nome' => 'Cuito Cuanavale', 'provincia_id' => Provincia::where('nome', 'Cuando')->first()->id],
            ['nome' => 'Cangandala', 'provincia_id' => Provincia::where('nome', 'Cuando')->first()->id],

            // Provincia: Uíge
            ['nome' => 'Uíge', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Dange Quitexe', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Ambuila', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Songo', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Bembe', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Negage', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Puri', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Cangola', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Damba', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Maquela do Zombo', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Bungo', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Mucaba', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Milunga', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Sanza Pombo', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Quimbele', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Buengas', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Alto Zaza', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Lucunga', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Massau', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Nsosso', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Quipedro', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Sacandica', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],
            ['nome' => 'Vista Alegre', 'provincia_id' => Provincia::where('nome', 'Uíge')->first()->id],

            // Província: Bié
            ['nome' => 'Cuemba', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Cunhinga', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Cuíto', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Nharea', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Chitembo', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Catengue', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Gume', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Malanje', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],
            ['nome' => 'Ganje', 'provincia_id' => Provincia::where('nome', 'Bié')->first()->id],

            // Província: Cabinda
            ['nome' => 'Cabinda', 'provincia_id' => Provincia::where('nome', 'Cabinda')->first()->id],
            ['nome' => 'Belize', 'provincia_id' => Provincia::where('nome', 'Cabinda')->first()->id],
            ['nome' => 'Buco Zau', 'provincia_id' => Provincia::where('nome', 'Cabinda')->first()->id],
            ['nome' => 'Cacongo', 'provincia_id' => Provincia::where('nome', 'Cabinda')->first()->id],

            // Província: Cubango
            ['nome' => 'Menongue', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Cuchi', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Cuangar', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Longa', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Mavinga', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Calai', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Dirico', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],
            ['nome' => 'Rivungo', 'provincia_id' =>  Provincia::where('nome', 'Cubango')->first()->id],

            // Província: Cuanza Norte
            ['nome' => 'Ambaca', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Banga', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Bolongongo', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Cambambe', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Cazengo', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Golungo Alto', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Gonguembo', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Lucala', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Quiculungo', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            ['nome' => 'Samba Cajú', 'provincia_id' => Provincia::where('nome', 'Cuanza Norte')->first()->id],
            // Província: Cuanza Sul
            ['nome' => 'Sumbe', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Amboim', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Cassongue', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Cela', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Conda', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Ebo', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Libolo', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Mussende', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Porto Amboim', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Quilenda', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Quibala', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],
            ['nome' => 'Seles', 'provincia_id' => Provincia::where('nome', 'Cuanza Sul')->first()->id],

            // Província: Zaire
            ['nome' => 'Mbanza Kongo', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],
            ['nome' => 'Nzeto', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],
            ['nome' => 'Nóqui', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],
            ['nome' => 'Cuimba', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],
            ['nome' => 'Soyo', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],
            ['nome' => 'Tomboco', 'provincia_id' => Provincia::where('nome', 'Zaire')->first()->id],

            // Província: Moxico
            ['nome' => 'Alto Zambeze', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Bundas', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Camanongue', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Léua', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Luacano', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Luau', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Luchazes', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Cameia', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],
            ['nome' => 'Moxico', 'provincia_id' => Provincia::where('nome', 'Moxico')->first()->id],

            // Província: Malanje
            ['nome' => 'Cacuso', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Caombo', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Calandula', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Cambundi-Catembo', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Cangandala', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Cuaba Nzoji', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Cunda-Dia-Baze', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Luquembo', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Malanje', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Marimba', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Massango', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Mucari', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Quela', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
            ['nome' => 'Quirima', 'provincia_id' => Provincia::where('nome', 'Malanje')->first()->id],
        ];




        foreach ($municipios as $municipio) {
            Municipio::create($municipio);
        }
    }
}
