<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FrequenciasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('frequencias')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $frequencias = [
            [
                'turma_id' => 1,
                'user_id' => 2,
                'sede_id' => 1,
                'hora_entrada' => '08:15:23',
                'hora_saida' => '17:30:45',
                'data' => Carbon::today()->subDays(3)->format('Y-m-d'),
                'status' => 'Presente',
                'observacoes' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'turma_id' => 1,
                'user_id' => 3,
                'sede_id' => 1,
                'hora_entrada' => null,
                'hora_saida' => null,
                'data' => Carbon::today()->subDays(3)->format('Y-m-d'),
                'status' => 'Ausente',
                'observacoes' => 'Atestado médico apresentado',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // Adicione mais registros conforme necessário
        ];

        DB::table('frequencias')->insert($frequencias);
    }
}
