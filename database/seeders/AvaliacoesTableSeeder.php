<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AvaliacoesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Desabilita as chaves estrangeiras temporariamente
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('avaliacoes')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $avaliacoes = [
            [
                'nota' => '8.5',
                'descricao' => 'O aluno demonstrou bom entendimento dos conceitos básicos.',
                'data_avaliacao' => Carbon::today()->subDays(15),
                'tipo_avaliacao' => 'Prova Escrita',
                'status' => true,
                'sede_id' => 1,
                'user_id' => 4, // ID de um aluno existente
                'turma_id' => 1, // ID de uma turma existente
                'curso_id' => 1, // ID de um curso existente
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nota' => '9.0',
                'descricao' => 'Excelente participação e domínio do conteúdo.',
                'data_avaliacao' => Carbon::today()->subDays(10),
                'tipo_avaliacao' => 'Apresentação Oral',
                'status' => true,
                'sede_id' => 1,
                'user_id' => 4,
                'turma_id' => 1,
                'curso_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nota' => '7.0',
                'descricao' => 'Desempenho regular, precisa melhorar na prática.',
                'data_avaliacao' => Carbon::today()->subDays(5),
                'tipo_avaliacao' => 'Projeto Prático',
                'status' => true,
                'sede_id' => 2,
                'user_id' => 4,
                'turma_id' => 1,
                'curso_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nota' => '10.0',
                'descricao' => 'Desempenho excepcional em todos os aspectos avaliados.',
                'data_avaliacao' => Carbon::today()->subDays(3),
                'tipo_avaliacao' => 'Trabalho Final',
                'status' => true,
                'sede_id' => 3,
                'user_id' => 4,
                'turma_id' => 1,
                'curso_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nota' => '6.5',
                'descricao' => 'Necessita de reforço nos conceitos teóricos.',
                'data_avaliacao' => Carbon::today(),
                'tipo_avaliacao' => 'Teste Teórico',
                'status' => false,
                'sede_id' => 1,
                'user_id' => 4,
                'turma_id' => 1,
                'curso_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('avaliacoes')->insert($avaliacoes);
    }
}
