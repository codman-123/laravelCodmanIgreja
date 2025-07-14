<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use App\Models\Turma;
use App\Models\SubModulo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TurmaController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $query = Turma::query();

        // Filtrar turmas por sede_id para secretários
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar turmas:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }
            $query->where('sede_id', $authUser->sede_id);
            Log::info('Filtrando turmas para secretário:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id
            ]);
        }

        // Aplicar filtros de busca
        $search = $request->input('search');
        $searchType = $request->input('search_type', 'nome');

        if ($search) {
            if ($searchType === 'id') {
                $query->where('id', $search);
            } else {
                $query->where('nome', 'like', "%{$search}%");
            }
        }

        $turmas = $query->with('sede')->get();
        Log::info('Turmas recuperadas:', [
            'count' => $turmas->count(),
            'turma_ids' => $turmas->pluck('id')->toArray()
        ]);

        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $submodulos = SubModulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo');

        // Filtrar professores pela sede do secretário
        if ($isSecretario) {
            $professores->where('sede_id', $authUser->sede_id);
        }

        $professores = $professores->get();

        return view('admin.menu.academico.turma', compact('turmas', 'sedes', 'submodulos', 'professores'));
    }

    public function create()
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $submodulos = SubModulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo');

        // Filtrar professores pela sede do secretário
        if ($isSecretario) {
            $professores->where('sede_id', $authUser->sede_id);
        }

        $professores = $professores->get();

        return view('admin.menu.academico.turma_create', compact('sedes', 'submodulos', 'professores'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando criação de turma - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            $today = Carbon::today()->toDateString();
            $tomorrow = Carbon::tomorrow()->toDateString();

            $validationRules = [
                'nome' => 'required|string|max:25',
                'capacidade' => 'required|integer',
                'status' => 'required|string|in:ativo,inativo',
                'horario_inicio' => [
                    'required',
                    'date_format:H:i',
                    function ($attribute, $value, $fail) {
                        $hour = (int) substr($value, 0, 2);
                        if ($hour < 7 || $hour > 18) {
                            $fail('A hora de início deve estar entre 07:00 até 18:00.');
                        }
                    },
                ],
                'horario_fim' => [
                    'required',
                    'date_format:H:i',
                    function ($attribute, $value, $fail) use ($request) {
                        $hour = (int) substr($value, 0, 2);
                        $start_hour = $request->input('horario_inicio');
                        if ($hour > 18 || ($hour == 18 && substr($value, 3, 2) != '00')) {
                            $fail('A hora de fim não pode ser após 18:00.');
                        }
                        if ($value <= $start_hour) {
                            $fail('A hora de fim deve ser posterior à hora de início.');
                        }
                    },
                ],
                'data_inicio' => "required|date|after_or_equal:{$today}",
                'data_fim' => "required|date|after_or_equal:{$tomorrow}|after:data_inicio",
                'sede_id' => 'required|exists:sedes,id',
                'submodulo_id' => 'required|exists:submodulos,id',
                'user_id' => 'required|exists:users,id',
            ];

            // Validar se o secretário está criando uma turma na sua própria sede
            if ($isSecretario) {
                $validated = $request->validate($validationRules);
                if ($validated['sede_id' != $authSedeId) {
                    Log::warning('Secretário tentou criar turma em sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autor authorized' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode criar turmas na sua sede.'])
                        ->withInput();
                }
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            // Garantir que o user_id (professor) pertence à mesma sede
            $professor = User::findOrFail($validated['user_id']);
            if ($isSecretario && $professor->sede_id != $authSedeId) {
                Log::warning('Secretário tentou associar professor de sede diferente:', [
                    'user_id' => $authUser->id,
                    'professor_id' => $validated['user_id'],
                    'sede_id_professor' => $professor->sede_id,
                    'sede_id_autorizada' => $authSedeId
                ]);
                return Redirect::back()
                    ->withErrors(['user_id' => 'O professor selecionado deve pertencer à sua sede.'])
                    ->withInput();
            }

            $turmaData = [
                'nome' => $validated['nome'],
                'capacidade' => $validated['capacidade'],
                'status' => $validated['status'],
                'horario_inicio' => $validated['horario_inicio'],
                'horario_fim' => $validated['horario_fim'],
                'data_inicio' => $validated['data_inicio'],
                'data_fim' => $validated['data_fim'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'submodulo_id' => $validated['submodulo_id'],
                'user_id' => $validated['user_id'],
            ];

            Log::info('Dados preparados para criação:', $turmaData);

            $turma = Turma::create($turmaData);
            Log::info('Turma criada com sucesso:', ['turma' => $turma->toArray()]);

            return Redirect::route('admin.menu.turma.index')
                ->with('success', 'Turma ' . $turma->nome . ' criada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar turma:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao criar a turma: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Turma $turma)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        // Verificar se o secretário está tentando editar uma turma de outra sede
        if ($isSecretario && $turma->sede_id != $authUser->sede_id) {
            Log::warning('Secretário tentou editar turma de sede diferente:', [
                'user_id' => $authUser->id,
                'turma_id' => $turma->id,
                'sede_id_turma' => $turma->sede_id,
                'sede_id_autorizada' => $authUser->sede_id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você só pode editar turmas da sua sede.']);
        }

        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $submodulos = SubModulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo');

        // Filtrar professores pela sede do secretário
        if ($isSecretario) {
            $professores->where('sede_id', $authUser->sede_id);
        }

        $professores = $professores->get();

        return view('components.academico.turma.atualizar_turma', compact('turma', 'sedes', 'submodulos', 'professores'));
    }

    public function update(Request $request, Turma $turma)
    {
        try {
            Log::info('Iniciando atualização de turma - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            // Verificar se o secretário está tentando atualizar uma turma de outra sede
            if ($isSecretario && $turma->sede_id != $authSedeId) {
                Log::warning('Secretário tentou atualizar turma de sede diferente:', [
                    'user_id' => $authUser->id,
                    'turma_id' => $turma->id,
                    'sede_id_turma' => $turma->sede_id,
                    'sede_id_autorizada' => $authSedeId
                ]);
                return Redirect::back()->withErrors(['error' => 'Você só pode atualizar turmas da sua sede.']);
            }

            $today = Carbon::today()->toDateString();
            $tomorrow = Carbon::tomorrow()->toDateString();

            $validationRules = [
                'nome' => 'required|string|max:25',
                'capacidade' => 'required|integer',
                'status' => 'required|string|in:ativo,inativo',
                'horario_inicio' => [
                    'required',
                    'date_format:H:i',
                    function ($attribute, $value, $fail) {
                        $hour = (int) substr($value, 0, 2);
                        if ($hour < 7 || $hour > 18) {
                            $fail('A hora de início deve estar entre 07:00 até 18:00.');
                        }
                    },
                ],
                'horario_fim' => [
                    'required',
                    'date_format:H:i',
                    function ($attribute, $value, $fail) use ($request) {
                        $hour = (int) substr($value, 0, 2);
                        $start_hour = $request->input('horario_inicio');
                        if ($hour > 18 || ($hour == 18 && substr($value, 3, 2) != '00')) {
                            $fail('A hora de fim não pode ser após 18:00.');
                        }
                        if ($value <= $start_hour) {
                            $fail('A hora de fim deve ser posterior à hora de início.');
                        }
                    },
                ],
                'data_inicio' => "required|date|after_or_equal:{$today}",
                'data_fim' => "required|date|after_or_equal:{$tomorrow}|after:data_inicio",
                'sede_id' => 'required|exists:sedes,id',
                'submodulo_id' => 'required|exists:submodulos,id',
                'user_id' => 'required|exists:users,id',
            ];

            // Validar se o secretário está atualizando uma turma na sua própria sede
            if ($isSecretario) {
                $validated = $request->validate($validationRules);
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou atualizar turma em sede diferente:', [
                        'user_id' => $authUser->id,
                        'turma_id' => $turma->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode atualizar turmas na sua sede.'])
                        ->withInput();
                }
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            // Garantir que o user_id (professor) pertence à mesma sede
            $professor = User::findOrFail($validated['user_id']);
            if ($isSecretario && $professor->sede_id != $authSedeId) {
                Log::warning('Secretário tentou associar professor de sede diferente:', [
                    'user_id' => $authUser->id,
                    'professor_id' => $validated['user_id'],
                    'sede_id_professor' => $professor->sede_id,
                    'sede_id_autorizada' => $authSedeId
                ]);
                return Redirect::back()
                    ->withErrors(['user_id' => 'O professor selecionado deve pertencer à sua sede.'])
                    ->withInput();
            }

            $turmaData = [
                'nome' => $validated['nome'],
                'capacidade' => $validated['capacidade'],
                'status' => $validated['status'],
                'horario_inicio' => $validated['horario_inicio'],
                'horario_fim' => $validated['horario_fim'],
                'data_inicio' => $validated['data_inicio'],
                'data_fim' => $validated['data_fim'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'submodulo_id' => $validated['submodulo_id'],
                'user_id' => $validated['user_id'],
            ];

            $turma->update($turmaData);
            Log::info('Turma atualizada com sucesso:', ['turma' => $turma->toArray()]);

            return Redirect::route('admin.menu.turma.index')
                ->with('success', 'Turma atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar turma:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao atualizar a turma: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(Turma $turma)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            // Verificar se o secretário está tentando excluir uma turma de outra sede
            if ($isSecretario && $turma->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou excluir turma de sede diferente:', [
                    'user_id' => $authUser->id,
                    'turma_id' => $turma->id,
                    'sede_id_turma' => $turma->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você só pode excluir turmas da sua sede.']);
            }

            $turma->delete();
            return Redirect::route('admin.menu.turma.index')
                ->with('success', 'Turma excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir turma:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao excluir a turma: ' . $e->getMessage()]);
        }
    }
}