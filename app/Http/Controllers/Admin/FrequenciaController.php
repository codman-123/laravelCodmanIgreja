<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frequencia;
use App\Models\Turma;
use App\Models\User;
use App\Models\Sede;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class FrequenciaController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $isProfessor = $authUser->nivel_acesso_id == 3;
        $query = Frequencia::query()->with(['aluno', 'turma', 'sede']);

        // Filtrar frequências por sede_id para secretários
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar frequências:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }
            $query->whereHas('turma', function ($q) use ($authUser) {
                $q->where('sede_id', $authUser->sede_id);
            });
            Log::info('Filtrando frequências para secretário:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id
            ]);
        }

        $frequencias = $query->get();
        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        
        // Professores só podem ver suas próprias turmas
        if ($isProfessor) {
            $turmas = Turma::where('user_id', $authUser->id)->where('status', 'ativo')->get();
        } else {
            $turmas = Turma::where('status', 'ativo');
            if ($isSecretario) {
                $turmas->where('sede_id', $authUser->sede_id);
            }
            $turmas = $turmas->get();
        }
        
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo');

        // Filtrar alunos por sede_id para secretários
        if ($isSecretario) {
            $alunos->where('sede_id', $authUser->sede_id);
        }

        $alunos = $alunos->get();

        return view('admin.menu.frequencia.frequencia', compact('frequencias', 'turmas', 'sedes', 'alunos'));
    }

    public function getAlunosPorTurma($turma_id)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            $turma = Turma::findOrFail($turma_id);

            // Verificar se a turma pertence à sede do secretário
            if ($isSecretario && $turma->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou acessar alunos de turma de sede diferente:', [
                    'user_id' => $authUser->id,
                    'turma_id' => $turma_id,
                    'sede_id_turma' => $turma->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return response()->json(['error' => 'A turma selecionada não pertence à sua sede.'], 403);
            }

            $alunos = User::where('nivel_acesso_id', 4)
                ->whereHas('matriculas', function ($query) use ($turma_id) {
                    $query->where('turma_id', $turma_id)->where('status', 'ativo');
                })
                ->where('status', 'ativo');

            // Filtrar alunos por sede_id para secretários
            if ($isSecretario) {
                $alunos->where('sede_id', $authUser->sede_id);
            }

            $alunos = $alunos->select(['id', 'name', 'sobrenome'])->get();

            // Verificar se já existe frequência para cada aluno na turma e data atual
            $dataAtual = now()->format('Y-m-d');
            $alunosComFrequencia = Frequencia::where('turma_id', $turma_id)
                ->where('data', $dataAtual)
                ->pluck('user_id')
                ->toArray();

            $alunos = $alunos->map(function ($aluno) use ($alunosComFrequencia) {
                $aluno->has_frequencia = in_array($aluno->id, $alunosComFrequencia);
                return $aluno;
            });

            Log::info("Alunos encontrados para turma {$turma_id}: " . $alunos->count());

            return response()->json($alunos);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning("Turma não encontrada: {$turma_id}");
            return response()->json(['error' => 'Turma não encontrada'], 404);
        } catch (\Exception $e) {
            Log::error("Erro ao buscar alunos para turma {$turma_id}: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao carregar alunos'], 500);
        }
    }

    

   

    public function gerarRelatorioPresenca(Request $request, $turma_id)
    {
        date_default_timezone_set('Africa/Luanda'); // Ensure correct timezone
        $turma = Turma::with(['professor', 'alunos'])->findOrFail($turma_id);
        $presencas = Frequencia::where('turma_id', $turma_id)
            ->with('aluno')
            ->orderBy('data', 'desc')
            ->get();
        $professor = $turma->professor;
        $alunos = $turma->alunos;
        $dataRelatorio = now()->format('d/m/Y H:i:s'); // Include seconds for precision
        $view = view('admin.menu.frequencia.presenca_relatorio_pdf', compact('turma', 'professor', 'alunos', 'presencas', 'dataRelatorio'))->render();
        $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
        $mpdf->WriteHTML($view);
        $nomeArquivo = 'relatorio_presenca_turma_' . $turma->id . '_' . now()->format('Ymd_His') . '.pdf';
        return response($mpdf->Output($nomeArquivo, 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $nomeArquivo . '"');
    }
}
