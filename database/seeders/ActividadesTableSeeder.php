<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ActividadesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('actividades')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $actividades = [
            [
                'nome' => 'Culto Dominical',
                'descricao' => 'Culto de adoração e pregação da palavra de Deus',
                'data_inicio' => Carbon::today(),
                'data_fim' => Carbon::today(),
                'horario_inicio' => '09:00:00',
                'horario_fim' => '11:30:00',
                'local' => 'Templo Principal',
                'sede_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Estudo Bíblico',
                'descricao' => 'Estudo aprofundado dos livros da Bíblia',
                'data_inicio' => Carbon::today()->addDay(),
                'data_fim' => Carbon::today()->addMonth(),
                'horario_inicio' => '19:00:00',
                'horario_fim' => '20:30:00',
                'local' => 'Salão Social',
                'sede_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Encontro de Jovens',
                'descricao' => 'Atividade de integração e estudo para jovens',
                'data_inicio' => Carbon::today()->addDays(2),
                'data_fim' => Carbon::today()->addDays(2),
                'horario_inicio' => '20:00:00',
                'horario_fim' => '22:00:00',
                'local' => 'Quadra Esportiva',
                'sede_id' => 2,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Campanha de Oração',
                'descricao' => 'Semana especial de oração e renovação espiritual',
                'data_inicio' => Carbon::today()->addWeek(),
                'data_fim' => Carbon::today()->addWeek()->addDays(6),
                'horario_inicio' => '18:00:00',
                'horario_fim' => '19:00:00',
                'local' => 'Capela de Oração',
                'sede_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Retiro Espiritual',
                'descricao' => 'Retiro anual para membros da igreja',
                'data_inicio' => Carbon::today()->addMonth(),
                'data_fim' => Carbon::today()->addMonth()->addDays(2),
                'horario_inicio' => '08:00:00',
                'horario_fim' => '20:00:00',
                'local' => 'Sítio da Igreja',
                'sede_id' => 3,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('actividades')->insert($actividades);
    }
}
