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

class FrequenciaController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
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
        $turmas = Turma::where('status', 'ativo');
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo');

        // Filtrar turmas e alunos por sede_id para secretários
        if ($isSecretario) {
            $turmas->where('sede_id', $authUser->sede_id);
            $alunos->where('sede_id', $authUser->sede_id);
        }

        $turmas = $turmas->get();
        $alunos = $alunos->get();

        return view('admin.menu.frequencia.frequencia', compact('frequencias', 'turmas', 'sedes', 'alunos'));
    }

    public function create()
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        if ($isSecretario && !$authUser->sede_id) {
            Log::warning('Secretário sem sede_id atribuído tentou acessar criação de frequência:', [
                'user_id' => $authUser->id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
        }

        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $turmas = Turma::where('status', 'ativo');
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo');

        // Filtrar turmas e alunos por sede_id para secretários
        if ($isSecretario) {
            $turmas->where('sede_id', $authUser->sede_id);
            $alunos->where('sede_id', $authUser->sede_id);
        }

        $turmas = $turmas->get();
        $alunos = $alunos->get();

        return view('admin.menu.frequencia.create', compact('turmas', 'sedes', 'alunos'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando criação de frequência - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            if ($isSecretario && !$authSedeId) {
                Log::warning('Secretário sem sede_id atribuído tentou criar frequência:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }

            $validationRules = [
                'turma_id' => 'required|exists:turmas,id',
                'user_id' => 'required|exists:users,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'observacoes' => 'nullable|string|max:255',
                'status' => 'required|string|in:Presente,Ausente',
            ];

            // Validar se o secretário está criando uma frequência para sua própria sede
            if ($isSecretario) {
                $validated = $request->validate($validationRules);
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou criar frequência em sede diferente:', [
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
                    Log::warning('Secretário tentou criar frequência para turma de sede diferente:', [
                        'user_id' => $authUser->id,
                        'turma_id' => $validated['turma_id'],
                        'sede_id_turma' => $turma->sede_id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['turma_id' => 'A turma selecionada deve pertencer à sua sede.'])
                        ->withInput();
                }

                // Verificar se o aluno pertence à sede do secretário
                $aluno = User::findOrFail($validated['user_id']);
                if ($aluno->sede_id != $authSedeId) {
                    Log::warning('Secretário tentou criar frequência para aluno de sede diferente:', [
                        'user_id' => $authUser->id,
                        'aluno_id' => $validated['user_id'],
                        'sede_id_aluno' => $aluno->sede_id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['user_id' => 'O aluno selecionado deve pertencer à sua sede.'])
                        ->withInput();
                }
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            // Verificar se o aluno está matriculado na turma
            $matricula = Matricula::where('user_id', $validated['user_id'])
                ->where('turma_id', $validated['turma_id'])
                ->where('status', 'ativo')
                ->first();

            if (!$matricula) {
                Log::warning('Aluno não matriculado na turma:', [
                    'user_id' => $validated['user_id'],
                    'turma_id' => $validated['turma_id']
                ]);
                return Redirect::back()->withErrors(['error' => 'O aluno não está matriculado nesta turma.'])->withInput();
            }

            $frequenciaData = [
                'turma_id' => $validated['turma_id'],
                'user_id' => $validated['user_id'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'data' => $validated['data'],
                'hora_entrada' => $validated['hora_entrada'],
                'hora_saida' => $validated['hora_saida'],
                'observacoes' => $validated['observacoes'],
                'status' => $validated['status'],
            ];

            Frequencia::create($frequenciaData);

            Log::info('Frequência criada com sucesso:', $frequenciaData);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência criada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar frequência:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->withErrors(['error' => 'Erro ao criar a frequência: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Frequencia $frequencia)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        // Verificar se a frequência pertence à sede do secretário
        if ($isSecretario && $frequencia->turma->sede_id != $authUser->sede_id) {
            Log::warning('Secretário tentou visualizar frequência de sede diferente:', [
                'user_id' => $authUser->id,
                'frequencia_id' => $frequencia->id,
                'sede_id_turma' => $frequencia->turma->sede_id,
                'sede_id_autorizada' => $authUser->sede_id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você só pode visualizar frequências da sua sede.']);
        }

        return view('admin.menu.frequencia.show', compact('frequencia'));
    }

    public function edit(Frequencia $frequencia)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        // Verificar se a frequência pertence à sede do secretário
        if ($isSecretario && $frequencia->turma->sede_id != $authUser->sede_id) {
            Log::warning('Secretário tentou editar frequência de sede diferente:', [
                'user_id' => $authUser->id,
                'frequencia_id' => $frequencia->id,
                'sede_id_turma' => $frequencia->turma->sede_id,
                'sede_id_autorizada' => $authUser->sede_id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você só pode editar frequências da sua sede.']);
        }

        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $turmas = Turma::where('status', 'ativo');
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo');

        // Filtrar turmas e alunos por sede_id para secretários
        if ($isSecretario) {
            $turmas->where('sede_id', $authUser->sede_id);
            $alunos->where('sede_id', $authUser->sede_id);
        }

        $turmas = $turmas->get();
        $alunos = $alunos->get();

        return view('components.frequencia.atualizar_frequencia', compact('frequencia', 'turmas', 'sedes', 'alunos'));
    }

    public function update(Request $request, Frequencia $frequencia)
    {
        try {
            Log::info('Iniciando atualização de frequência - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            // Verificar se a frequência pertence à sede do secretário
            if ($isSecretario && $frequencia->turma->sede_id != $authSedeId) {
                Log::warning('Secretário tentou atualizar frequência de sede diferente:', [
                    'user_id' => $authUser->id,
                    'frequencia_id' => $frequencia->id,
                    'sede_id_turma' => $frequencia->turma->sede_id,
                    'sede_id_autorizada' => $authSedeId
                ]);
                return Redirect::back()->withErrors(['error' => 'Você só pode atualizar frequências da sua sede.']);
            }

            $validationRules = [
                'turma_id' => 'required|exists:turmas,id',
                'user_id' => 'required|exists:users,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'observacoes' => 'nullable|string|max:255',
                'status' => 'required|string|in:Presente,Ausente',
            ];

            // Validar se o secretário está atualizando uma frequência para sua própria sede
            if ($isSecretario) {
                $validated = $request->validate($validationRules);
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou atualizar frequência em sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode atualizar frequências na sua sede.'])
                        ->withInput();
                }

                // Verificar se a turma pertence à sede do secretário
                $turma = Turma::findOrFail($validated['turma_id']);
                if ($turma->sede_id != $authSedeId) {
                    Log::warning('Secretário tentou atualizar frequência para turma de sede diferente:', [
                        'user_id' => $authUser->id,
                        'turma_id' => $validated['turma_id'],
                        'sede_id_turma' => $turma->sede_id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['turma_id' => 'A turma selecionada deve pertencer à sua sede.'])
                        ->withInput();
                }

                // Verificar se o aluno pertence à sede do secretário
                $aluno = User::findOrFail($validated['user_id']);
                if ($aluno->sede_id != $authSedeId) {
                    Log::warning('Secretário tentou atualizar frequência para aluno de sede diferente:', [
                        'user_id' => $authUser->id,
                        'aluno_id' => $validated['user_id'],
                        'sede_id_aluno' => $aluno->sede_id,
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['user_id' => 'O aluno selecionado deve pertencer à sua sede.'])
                        ->withInput();
                }
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            // Verificar se o aluno está matriculado na turma
            $matricula = Matricula::where('user_id', $validated['user_id'])
                ->where('turma_id', $validated['turma_id'])
                ->where('status', 'ativo')
                ->first();

            if (!$matricula) {
                Log::warning('Aluno não matriculado na turma:', [
                    'user_id' => $validated['user_id'],
                    'turma_id' => $validated['turma_id']
                ]);
                return Redirect::back()->withErrors(['error' => 'O aluno não está matriculado nesta turma.'])->withInput();
            }

            $frequenciaData = [
                'turma_id' => $validated['turma_id'],
                'user_id' => $validated['user_id'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'data' => $validated['data'],
                'hora_entrada' => $validated['hora_entrada'],
                'hora_saida' => $validated['hora_saida'],
                'observacoes' => $validated['observacoes'],
                'status' => $validated['status'],
            ];

            $frequencia->update($frequenciaData);

            Log::info('Frequência atualizada com sucesso:', $frequenciaData);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar frequência:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a frequência: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Frequencia $frequencia)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            // Verificar se a frequência pertence à sede do secretário
            if ($isSecretario && $frequencia->turma->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou excluir frequência de sede diferente:', [
                    'user_id' => $authUser->id,
                    'frequencia_id' => $frequencia->id,
                    'sede_id_turma' => $frequencia->turma->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você só pode excluir frequências da sua sede.']);
            }

            $frequencia->delete();

            Log::info('Frequência excluída com sucesso:', ['frequencia_id' => $frequencia->id]);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir frequência:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->withErrors(['error' => 'Erro ao excluir a frequência: ' . $e->getMessage()]);
        }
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

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Presenças marcadas com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao marcar múltiplas frequências:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->withErrors(['error' => 'Erro ao marcar presenças: ' . $e->getMessage()])->withInput();
        }
    }
}
