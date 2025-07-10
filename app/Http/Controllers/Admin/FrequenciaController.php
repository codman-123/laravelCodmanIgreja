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
use App\Models\Actividade;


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
        $actividades = Actividade::all();
        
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

        return view('admin.menu.frequencia.frequencia', compact('frequencias', 'turmas', 'sedes', 'alunos', 'actividades'));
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

    public function storeMultiple(Request $request)
    {
        try {
            Log::info('Iniciando criação de múltiplas frequências - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $isProfessor = $authUser->nivel_acesso_id == 3;
            $authSedeId = $authUser->sede_id;

            if ($isSecretario && !$authSedeId) {
                Log::warning('Secretário sem sede_id atribuído tentou criar múltiplas frequências:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }

            $validationRules = [
                'turma_id' => 'required|exists:turmas,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'alunos' => 'required|array|min:1',
                'alunos.*.selected' => 'nullable|boolean',
                'alunos.*.status' => 'required|string|in:Presente,Ausente',
            ];

            // Professores só podem marcar presença para suas próprias turmas
            if ($isProfessor) {
                $turma = Turma::where('id', $request->turma_id)
                    ->where('user_id', $authUser->id)
                    ->first();
                if (!$turma) {
                    return Redirect::back()->withErrors(['turma_id' => 'Você só pode marcar presença para turmas em que está vinculado.']);
                }
            }

            // Validar se o secretário está criando frequências para sua própria sede
            if ($isSecretario) {
                $validated = $request->validate($validationRules);
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou criar múltiplas frequências em sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode criar frequências na sua sede.'])
                        ->withInput();
                }

                // Verificar se a turma pertence à sede do secretário
                $turma = Turma::findOrFail($validated['turma_id']);
                if ($turma->sede_id != $authSedeId) {
                    Log::warning('Secretário tentou criar múltiplas frequências para turma de sede diferente:', [
                        'user_id' => $authUser->id,
                        'turma_id' => $validated['turma_id'],
                        'sede_id_turma' => $turma->sede_id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['turma_id' => 'A turma selecionada deve pertencer à sua sede.'])
                        ->withInput();
                }
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            // Verificar se os alunos selecionados estão matriculados na turma e pertencem à sede correta
            $alunoIds = array_keys($request->alunos);
            if (empty($alunoIds)) {
                Log::warning('Nenhum aluno selecionado para marcar presenças:', [
                    'turma_id' => $validated['turma_id'],
                    'sede_id' => $validated['sede_id']
                ]);
                return Redirect::back()
                    ->withErrors(['alunos' => 'Selecione pelo menos um aluno para marcar a presença.'])
                    ->withInput();
            }

            $matriculasValidas = Matricula::where('turma_id', $validated['turma_id'])
                ->whereIn('user_id', $alunoIds)
                ->where('status', 'ativo')
                ->pluck('user_id')
                ->toArray();

            if ($isSecretario) {
                // Verificar se os alunos pertencem à sede do secretário
                $alunosValidos = User::whereIn('id', $alunoIds)
                    ->where('sede_id', $authSedeId)
                    ->pluck('id')
                    ->toArray();

                $alunoIds = array_intersect($alunoIds, $alunosValidos);
                if (empty($alunoIds)) {
                    Log::warning('Nenhum aluno selecionado pertence à sede do secretário:', [
                        'user_id' => $authUser->id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['alunos' => 'Nenhum aluno selecionado pertence à sua sede.'])
                        ->withInput();
                }
            }

            // Verificar se já existe frequência para algum aluno na turma e data
            $existingFrequencias = Frequencia::where('turma_id', $validated['turma_id'])
                ->where('data', $validated['data'])
                ->whereIn('user_id', $alunoIds)
                ->pluck('user_id')
                ->toArray();

            if (!empty($existingFrequencias)) {
                $alunoNomes = User::whereIn('id', $existingFrequencias)
                    ->pluck('name')
                    ->toArray();
                Log::warning('Tentativa de criar frequências duplicadas:', [
                    'turma_id' => $validated['turma_id'],
                    'data' => $validated['data'],
                    'alunos_com_frequencia' => $existingFrequencias
                ]);
                return Redirect::back()
                    ->withErrors(['alunos' => 'Já existem frequências registradas para os seguintes alunos nesta turma e data: ' . implode(', ', $alunoNomes)])
                    ->withInput();
            }

            $frequenciasCriadas = 0;
            foreach ($request->alunos as $user_id => $data) {
                if (isset($data['selected']) && $data['selected'] && in_array($user_id, $matriculasValidas) && in_array($user_id, $alunoIds)) {
                    Frequencia::create([
                        'turma_id' => $validated['turma_id'],
                        'user_id' => $user_id,
                        'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                        'data' => $validated['data'],
                        'hora_entrada' => $validated['hora_entrada'],
                        'hora_saida' => $validated['hora_saida'],
                        'status' => $data['status'],
                        'observacoes' => null,
                    ]);
                    $frequenciasCriadas++;
                }
            }

            if ($frequenciasCriadas === 0) {
                Log::warning('Nenhuma frequência criada: nenhum aluno válido selecionado.', [
                    'turma_id' => $validated['turma_id'],
                    'sede_id' => $validated['sede_id']
                ]);
                return Redirect::back()
                    ->withErrors(['alunos' => 'Nenhuma frequência foi criada. Verifique se os alunos selecionados estão matriculados na turma.'])
                    ->withInput();
            }

            Log::info('Múltiplas frequências criadas com sucesso:', ['count' => $frequenciasCriadas]);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Presença de aluno marcada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao marcar múltiplas frequências:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'Erro ao marcar presença: ' . $e->getMessage())->withInput();
        }
    }

    public function gerarRelatorioPresenca(Request $request, $turma_id)
    {
        date_default_timezone_set('Africa/Luanda'); // Ensure correct timezone
        $turma = Turma::with(['professor', 'alunos'])->findOrFail($turma_id);
        $presencas = Frequencia::where('turma_id', $turma_id)
            ->with('aluno')
            ->orderBy('created_at', 'desc')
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
