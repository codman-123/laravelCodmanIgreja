<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notificacao;
use App\Models\User;

class NotificacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar usuários alunos
        $alunos = User::where('nivel_acesso_id', 3)->get();

        foreach ($alunos as $aluno) {
            // Criar algumas notificações de teste
            Notificacao::create([
                'user_id' => $aluno->id,
                'titulo' => 'Nova Atividade',
                'mensagem' => 'Nova atividade "Estudo Bíblico" programada para amanhã às 19:00',
                'tipo' => 'info',
                'icone' => 'fas fa-calendar',
                'lida' => false,
                'link' => route('aluno.actividades'),
                'dados_extras' => [
                    'actividade_id' => 1,
                    'data_inicio' => now()->addDay()->format('Y-m-d H:i:s'),
                    'local' => 'Sala Principal'
                ]
            ]);

            Notificacao::create([
                'user_id' => $aluno->id,
                'titulo' => 'Nova Avaliação',
                'mensagem' => 'Você tem uma nova avaliação disponível na disciplina "História da Igreja"',
                'tipo' => 'success',
                'icone' => 'fas fa-clipboard-check',
                'lida' => false,
                'link' => route('aluno.avaliacoes'),
                'dados_extras' => [
                    'avaliacao_id' => 1,
                    'disciplina' => 'História da Igreja'
                ]
            ]);

            Notificacao::create([
                'user_id' => $aluno->id,
                'titulo' => 'Frequência Registrada',
                'mensagem' => 'Sua presença foi registrada na aula de hoje',
                'tipo' => 'success',
                'icone' => 'fas fa-clipboard',
                'lida' => true,
                'link' => route('aluno.frequencias'),
                'dados_extras' => [
                    'data' => now()->format('Y-m-d'),
                    'status' => 'Presente'
                ]
            ]);

            Notificacao::create([
                'user_id' => $aluno->id,
                'titulo' => 'Lembrete de Atividade',
                'mensagem' => 'Não se esqueça da atividade "Culto de Jovens" hoje às 20:00',
                'tipo' => 'warning',
                'icone' => 'fas fa-exclamation-triangle',
                'lida' => false,
                'link' => route('aluno.actividades'),
                'dados_extras' => [
                    'actividade_id' => 2,
                    'data_inicio' => now()->setTime(20, 0)->format('Y-m-d H:i:s'),
                    'local' => 'Auditório'
                ]
            ]);
        }
    }
}
