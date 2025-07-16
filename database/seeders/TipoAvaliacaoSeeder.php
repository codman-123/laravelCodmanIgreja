<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoAvaliacao;

class TipoAvaliacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiposAvaliacao = [
            [
                'nome' => 'Teste Escrito',
                'descricao' => 'Avaliação escrita com questões objetivas e subjetivas sobre o conteúdo ministrado.',
            ],
            [
                'nome' => 'Prova Oral',
                'descricao' => 'Avaliação realizada através de apresentação oral ou questionamento direto.',
            ],
            [
                'nome' => 'Trabalho Prático',
                'descricao' => 'Avaliação baseada na realização de atividades práticas e projetos.',
            ],
            [
                'nome' => 'Participação',
                'descricao' => 'Avaliação contínua baseada na participação ativa nas aulas e atividades.',
            ],
            [
                'nome' => 'Apresentação',
                'descricao' => 'Avaliação através de apresentações individuais ou em grupo sobre temas específicos.',
            ],
            [
                'nome' => 'Reflexão Bíblica',
                'descricao' => 'Avaliação baseada na capacidade de interpretação e reflexão sobre textos bíblicos.',
            ],
            [
                'nome' => 'Projeto Final',
                'descricao' => 'Avaliação através de um projeto final que integra todo o conteúdo do curso.',
            ],
            [
                'nome' => 'Autoavaliação',
                'descricao' => 'Avaliação onde o aluno reflete sobre seu próprio progresso e aprendizagem.',
            ],
            [
                'nome' => 'Avaliação Contínua',
                'descricao' => 'Avaliação baseada no desempenho contínuo ao longo do período letivo.',
            ],
            [
                'nome' => 'Seminário',
                'descricao' => 'Avaliação através de seminários onde os alunos apresentam e discutem temas específicos.',
            ],
        ];

        foreach ($tiposAvaliacao as $tipo) {
            TipoAvaliacao::create($tipo);
        }
    }
}
