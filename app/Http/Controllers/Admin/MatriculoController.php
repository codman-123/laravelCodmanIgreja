<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matricula;
use App\Models\Turma;
use App\Models\User;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class MatriculoController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $query = Matricula::query();

        // Filtrar matrículas por sede para secretários
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar matrículas:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }
            $query->where('sede_id', $authUser->sede_id);
        }

        // Aplicar filtros de busca
        $search = $request->input('search');
        $searchType = $request->input('search_type', 'aluno');

        if ($search) {
            if ($searchType === 'id') {
                $query->where('id', $search);
            } elseif ($searchType === 'aluno') {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'turma') {
                $query->whereHas('turma', function ($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%");
                });
            }
        }

        $matriculas = $query->with(['user', 'turma', 'sede'])->get();
        
        // Carregar turmas e sedes para os formulários
        if ($isSecretario) {
            $turmas = Turma::where('sede_id', $authUser->sede_id)->where('status', 'ativo')->get();
            $sedes = Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get();
            
            $matriculas = $query->with(['user', 'turma', 'sede'])->whereSedeId($authUser->sede_id)->get();
        } else {
            $turmas = Turma::where('status', 'ativo')->get();
            $sedes = Sede::where('status', 'ativo')->get();
        }

        return view('admin.menu.academico.matricula', compact('matriculas', 'turmas', 'sedes', 'isSecretario', 'authUser'));
    }

    public function getUsuariosNaoMatriculados(Request $request)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            
            // Buscar usuários que são alunos (nivel_acesso_id = 4)
            $query = User::where('nivel_acesso_id', 4)->where('status', 'ativo');
            
            // Filtrar por sede se for secretário
            if ($isSecretario) {
                if (!$authUser->sede_id) {
                    return response()->json(['error' => 'Você não está associado a nenhuma sede.'], 400);
                }
                $query->where('sede_id', $authUser->sede_id);
            }
            
            // Excluir usuários que já estão matriculados em alguma turma ativa
            $query->whereDoesntHave('matriculas', function ($q) {
                $q->where('status', 'ativo');
            });
            
            // Aplicar filtro de busca se fornecido
            $search = $request->input('search');
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            $usuarios = $query->with(['municipio.provincia'])->get();
            
            // Calcular idade e categorizar alunos
            $usuariosComIdade = $usuarios->map(function ($usuario) {
                $idade = \Carbon\Carbon::parse($usuario->data_nascimento)->age;
                $categoria = $idade >= 5 && $idade <= 11 ? 'juventudes' : ($idade >= 12 ? 'manutencao' : 'invalido');
                
                return [
                    'id' => $usuario->id,
                    'name' => $usuario->name,
                    'sobrenome' => $usuario->sobrenome,
                    'email' => $usuario->email,
                    'telefone' => $usuario->telefone,
                    'idade' => $idade,
                    'categoria' => $categoria,
                    'municipio' => $usuario->municipio ? $usuario->municipio->nome : 'N/A',
                    'provincia' => $usuario->municipio && $usuario->municipio->provincia ? $usuario->municipio->provincia->nome : 'N/A'
                ];
            });
            
            return response()->json([
                'success' => true,
                'usuarios' => $usuariosComIdade
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao buscar usuários não matriculados:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Erro ao buscar usuários: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verificarCapacidadeTurma(Request $request)
    {
        try {
            $turmaId = $request->input('turma_id');
            $turma = Turma::findOrFail($turmaId);
            
            // Contar matrículas ativas na turma
            $matriculasAtivas = Matricula::where('turma_id', $turmaId)
                                        ->where('status', 'ativo')
                                        ->count();
            
            $espacoDisponivel = $turma->capacidade - $matriculasAtivas;
            
            return response()->json([
                'success' => true,
                'turma' => $turma,
                'matriculas_ativas' => $matriculasAtivas,
                'capacidade_total' => $turma->capacidade,
                'espaco_disponivel' => $espacoDisponivel,
                'tem_espaco' => $espacoDisponivel > 0
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao verificar capacidade da turma:', [
                'error' => $e->getMessage(),
                'turma_id' => $request->input('turma_id')
            ]);
            
            return response()->json([
                'error' => 'Erro ao verificar capacidade: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando matrícula - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            $validationRules = [
                'user_id' => 'required|exists:users,id',
                'turma_id' => 'required|exists:turmas,id',
                'data_matricula' => 'nullable|date',
                'status' => 'required|string|in:ativo,inativo',
            ];

            $validated = $request->validate($validationRules);

            // Verificar se o usuário já está matriculado em alguma turma ativa
            $matriculaExistente = Matricula::where('user_id', $validated['user_id'])
                                          ->where('status', 'ativo')
                                          ->first();

            if ($matriculaExistente) {
                Log::warning('Tentativa de matricular usuário já matriculado:', [
                    'user_id' => $validated['user_id'],
                    'matricula_existente_id' => $matriculaExistente->id
                ]);
                return Redirect::back()
                    ->withErrors(['error' => 'Este usuário já está matriculado em uma turma ativa.'])
                    ->withInput();
            }

            // Verificar capacidade da turma
            $turma = Turma::findOrFail($validated['turma_id']);
            $matriculasAtivas = Matricula::where('turma_id', $validated['turma_id'])
                                        ->where('status', 'ativo')
                                        ->count();

            if ($matriculasAtivas >= $turma->capacidade) {
                Log::warning('Tentativa de matricular em turma lotada:', [
                    'turma_id' => $validated['turma_id'],
                    'capacidade' => $turma->capacidade,
                    'matriculas_ativas' => $matriculasAtivas
                ]);
                return Redirect::back()
                    ->withErrors(['error' => 'Esta turma está lotada. Capacidade: ' . $turma->capacidade . ', Matriculados: ' . $matriculasAtivas])
                    ->withInput();
            }

            // Verificar se o secretário pode matricular nesta sede
            if ($isSecretario) {
                if ($turma->sede_id != $authUser->sede_id) {
                    Log::warning('Secretário tentou matricular em turma de sede diferente:', [
                        'user_id' => $authUser->id,
                        'turma_sede_id' => $turma->sede_id,
                        'auth_sede_id' => $authUser->sede_id
                    ]);
                    return Redirect::back()
                        ->withErrors(['error' => 'Você só pode matricular alunos em turmas da sua sede.'])
                        ->withInput();
                }
            }

            $matriculaData = [
                'user_id' => $validated['user_id'],
                'turma_id' => $validated['turma_id'],
                'sede_id' => $turma->sede_id,
                'data_matricula' => $validated['data_matricula'] ?? now(),
                'status' => $validated['status'],
            ];

            Log::info('Dados preparados para matrícula:', $matriculaData);

            $matricula = Matricula::create($matriculaData);
            Log::info('Matrícula criada com sucesso:', ['matricula' => $matricula->toArray()]);

            // Ativar o status do aluno ao ser matriculado
            $aluno = User::find($matricula->user_id);
            if ($aluno && $aluno->nivel_acesso_id == 4 && $aluno->status !== 'ativo') {
                $aluno->status = 'ativo';
                $aluno->save();
                Log::info('Status do aluno ativado automaticamente após matrícula.', ['user_id' => $aluno->id]);
            }

            return Redirect::route('admin.menu.matricula.index')
                ->with('success', 'Aluno matriculado com sucesso na turma ' . $turma->nome . '!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar matrícula:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao criar a matrícula: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function update(Request $request, Matricula $matricula)
    {
        try {
            Log::info('Iniciando atualização de matrícula - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            // Verificar se o secretário pode editar esta matrícula
            if ($isSecretario && $matricula->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou editar matrícula de sede diferente:', [
                    'user_id' => $authUser->id,
                    'matricula_id' => $matricula->id,
                    'sede_id_matricula' => $matricula->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não tem permissão para editar esta matrícula.']);
            }

            $validationRules = [
                'turma_id' => 'required|exists:turmas,id',
                'data_matricula' => 'nullable|date',
                'status' => 'required|string|in:ativo,inativo',
            ];

            $validated = $request->validate($validationRules);

            // Se estiver mudando de turma, verificar capacidade da nova turma
            if ($validated['turma_id'] != $matricula->turma_id) {
                $novaTurma = Turma::findOrFail($validated['turma_id']);
                $matriculasAtivas = Matricula::where('turma_id', $validated['turma_id'])
                                            ->where('status', 'ativo')
                                            ->count();

                if ($matriculasAtivas >= $novaTurma->capacidade) {
                    Log::warning('Tentativa de transferir para turma lotada:', [
                        'turma_id' => $validated['turma_id'],
                        'capacidade' => $novaTurma->capacidade,
                        'matriculas_ativas' => $matriculasAtivas
                    ]);
                    return Redirect::back()
                        ->withErrors(['error' => 'A turma de destino está lotada.'])
                        ->withInput();
                }
            }

            $matriculaData = [
                'turma_id' => $validated['turma_id'],
                'data_matricula' => $validated['data_matricula'] ?? $matricula->data_matricula,
                'status' => $validated['status'],
            ];

            Log::info('Dados preparados para atualização:', $matriculaData);

            $matricula->update($matriculaData);
            Log::info('Matrícula atualizada com sucesso:', ['matricula' => $matricula->toArray()]);

            return Redirect::route('admin.menu.matricula.index')
                ->with('success', 'Matrícula atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar matrícula:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao atualizar a matrícula: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(Matricula $matricula)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            // Verificar se o secretário pode excluir esta matrícula
            if ($isSecretario && $matricula->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou excluir matrícula de sede diferente:', [
                    'user_id' => $authUser->id,
                    'matricula_id' => $matricula->id,
                    'sede_id_matricula' => $matricula->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não tem permissão para excluir esta matrícula.']);
            }

            $nomeAluno = $matricula->user->name . ' ' . $matricula->user->sobrenome;
            $nomeTurma = $matricula->turma->nome;
            
            $matricula->delete();

            Log::info('Matrícula excluída com sucesso:', [
                'matricula_id' => $matricula->id,
                'aluno' => $nomeAluno,
                'turma' => $nomeTurma
            ]);

            return Redirect::route('admin.menu.matricula.index')
                ->with('success', 'Matrícula do aluno ' . $nomeAluno . ' na turma ' . $nomeTurma . ' excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir matrícula:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao excluir a matrícula: ' . $e->getMessage()]);
        }
    }

    public function getTurmasPorCategoria(Request $request)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $categoria = $request->input('categoria'); // 'juventudes' ou 'manutencao'
            
            $query = Turma::where('status', 'ativo');
            
            // Filtrar por sede se for secretário
            if ($isSecretario) {
                if (!$authUser->sede_id) {
                    return response()->json(['error' => 'Você não está associado a nenhuma sede.'], 400);
                }
                $query->where('sede_id', $authUser->sede_id);
            }
            
            // Filtrar por categoria baseada no submódulo
            if ($categoria === 'juventudes') {
                // Buscar submódulos que são para juventudes (idade 5-11)
                $query->whereHas('submodulo', function ($q) {
                    $q->where('nome', 'like', '%juventude%')
                      ->orWhere('nome', 'like', '%juventudes%');
                });
            } elseif ($categoria === 'manutencao') {
                // Buscar submódulos que são para manutenção (idade 12+)
                $query->whereHas('submodulo', function ($q) {
                    $q->where('nome', 'like', '%manutencao%')
                      ->orWhere('nome', 'like', '%manutenção%');
                });
            }
            
            $turmas = $query->with(['sede', 'submodulo.modulo'])->get();
            
            // Calcular vagas disponíveis para cada turma
            $turmasComVagas = $turmas->map(function ($turma) {
                $matriculasAtivas = Matricula::where('turma_id', $turma->id)
                                            ->where('status', 'ativo')
                                            ->count();
                $vagasDisponiveis = $turma->capacidade - $matriculasAtivas;
                
                return [
                    'id' => $turma->id,
                    'nome' => $turma->nome,
                    'capacidade' => $turma->capacidade,
                    'matriculas_ativas' => $matriculasAtivas,
                    'vagas_disponiveis' => $vagasDisponiveis,
                    'sede' => $turma->sede->nome,
                    'submodulo' => $turma->submodulo->nome,
                    'modulo' => $turma->submodulo->modulo->nome
                ];
            });
            
            Log::info('Turmas encontradas por categoria:', [
                'categoria' => $categoria,
                'quantidade' => $turmasComVagas->count(),
                'turmas' => $turmasComVagas->toArray()
            ]);
            
            return response()->json([
                'success' => true,
                'turmas' => $turmasComVagas
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao buscar turmas por categoria:', [
                'error' => $e->getMessage(),
                'categoria' => $request->input('categoria')
            ]);
            
            return response()->json([
                'error' => 'Erro ao buscar turmas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function matricularEmLote(Request $request)
    {
        try {
            Log::info('Iniciando matrícula em lote - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            $validationRules = [
                'alunos' => 'required|array|min:1',
                'alunos.*' => 'required|integer|exists:users,id',
                'turma_id' => 'required|exists:turmas,id',
            ];

            $validated = $request->validate($validationRules);

            // Verificar se o secretário pode matricular nesta turma
            $turma = Turma::findOrFail($validated['turma_id']);
            if ($isSecretario && $turma->sede_id != $authUser->sede_id) {
                return response()->json([
                    'error' => 'Você só pode matricular alunos em turmas da sua sede.'
                ], 403);
            }

            // Verificar capacidade da turma
            $matriculasAtivas = Matricula::where('turma_id', $validated['turma_id'])
                                        ->where('status', 'ativo')
                                        ->count();
            
            $vagasDisponiveis = $turma->capacidade - $matriculasAtivas;
            $alunosParaMatricular = count($validated['alunos']);

            if ($alunosParaMatricular > $vagasDisponiveis) {
                return response()->json([
                    'error' => "A turma só tem {$vagasDisponiveis} vagas disponíveis, mas você tentou matricular {$alunosParaMatricular} alunos."
                ], 400);
            }

            // Verificar se os alunos já estão matriculados
            $alunosJaMatriculados = Matricula::whereIn('user_id', $validated['alunos'])
                                            ->where('status', 'ativo')
                                            ->with('user')
                                            ->get();

            if ($alunosJaMatriculados->isNotEmpty()) {
                $nomesAlunos = $alunosJaMatriculados->pluck('user.name')->implode(', ');
                return response()->json([
                    'error' => "Os seguintes alunos já estão matriculados: {$nomesAlunos}"
                ], 400);
            }

            // Criar matrículas com data de hoje
            $matriculasCriadas = [];
            $dataMatricula = now()->format('Y-m-d'); // Sempre hoje

            foreach ($validated['alunos'] as $alunoId) {
                $matricula = Matricula::create([
                    'user_id' => $alunoId,
                    'turma_id' => $validated['turma_id'],
                    'sede_id' => $turma->sede_id,
                    'data_matricula' => $dataMatricula,
                    'status' => 'ativo',
                ]);

                $matriculasCriadas[] = $matricula;
            }

            Log::info('Matrículas em lote criadas com sucesso:', [
                'quantidade' => count($matriculasCriadas),
                'turma' => $turma->nome,
                'data_matricula' => $dataMatricula
            ]);

            return response()->json([
                'success' => true,
                'message' => count($matriculasCriadas) . ' alunos matriculados com sucesso na turma ' . $turma->nome,
                'matriculas_criadas' => count($matriculasCriadas)
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao realizar matrícula em lote:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Erro ao realizar matrícula em lote: ' . $e->getMessage()
            ], 500);
        }
    }

    public function matriculaLote()
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        if ($isSecretario && !$authUser->sede_id) {
            Log::warning('Secretário sem sede_id atribuído tentou acessar matrícula em lote:', [
                'user_id' => $authUser->id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
        }

        return view('admin.menu.academico.matricula_lote', compact('isSecretario', 'authUser'));
    }
}
