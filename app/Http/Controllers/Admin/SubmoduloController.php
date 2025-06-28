<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use App\Models\SubModulo;
use App\Models\Modulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SubmoduloController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $query = SubModulo::query();

        // Debug: Log do usuário
        Log::info('Usuário acessando submódulos:', [
            'user_id' => $authUser->id,
            'nivel_acesso_id' => $authUser->nivel_acesso_id,
            'sede_id' => $authUser->sede_id,
            'isSecretario' => $isSecretario
        ]);

        // Filtrar submodulos por sede_id para secretários
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar submodulos:', [
                    'user_id' => $authUser->id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não está associado a nenhuma sede.']);
            }
            $query->where('sede_id', $authUser->sede_id);
            Log::info('Filtrando submodulos para secretário:', [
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

        // Carregar todos os submódulos com relacionamentos
        $submodulos = $query->with(['sede', 'modulo'])->get();
        
        Log::info('Submodulos recuperados:', [
            'count' => $submodulos->count(),
            'submodulo_ids' => $submodulos->pluck('id')->toArray()
        ]);

        // Carregar sedes e módulos para os formulários
        if ($isSecretario) {
            $sedes = Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get();
        } else {
            $sedes = Sede::where('status', 'ativo')->get();
        }
        $modulos = Modulo::where('status', 'ativo')->get();

        return view('admin.menu.submodulo.submodulo', compact('submodulos', 'sedes', 'modulos', 'isSecretario', 'authUser'));
    }

    public function create()
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $modulos = Modulo::where('status', 'ativo')->get();

        return view('admin.menu.academico.submodulo_create', compact('sedes', 'modulos'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando criação de submodulo - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            $validationRules = [
                'nome' => 'required|string|max:255',
                'descricao' => 'required|string',
                'status' => 'required|string|in:ativo,inativo',
                'sede_id' => 'required|exists:sedes,id',
                'modulo_id' => 'required|exists:modulos,id',
            ];

            $validated = $request->validate($validationRules);

            // Para secretários, garantir que a sede seja a deles
            if ($isSecretario) {
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou criar submodulo em sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode criar submódulos na sua sede.'])
                        ->withInput();
                }
            }

            Log::info('Dados validados com sucesso:', $validated);

            $submoduloData = [
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'],
                'status' => $validated['status'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'modulo_id' => $validated['modulo_id'],
            ];

            Log::info('Dados preparados para criação:', $submoduloData);

            $submodulo = SubModulo::create($submoduloData);
            Log::info('Submodulo criado com sucesso:', ['submodulo' => $submodulo->toArray()]);

            return Redirect::route('admin.menu.submodulo.index')
                ->with('success', 'Submodulo ' . $submodulo->nome . ' criado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar submodulo:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao criar o submodulo: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(SubModulo $submodulo)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;

        // Verificar se o secretário pode editar este submodulo
        if ($isSecretario && $submodulo->sede_id != $authUser->sede_id) {
            Log::warning('Secretário tentou editar submodulo de sede diferente:', [
                'user_id' => $authUser->id,
                'submodulo_id' => $submodulo->id,
                'sede_id_submodulo' => $submodulo->sede_id,
                'sede_id_autorizada' => $authUser->sede_id
            ]);
            return Redirect::back()->withErrors(['error' => 'Você não tem permissão para editar este submodulo.']);
        }

        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->where('status', 'ativo')->get() : Sede::where('status', 'ativo')->get();
        $modulos = Modulo::where('status', 'ativo')->get();

        return view('components.submodulo.atualizar_submodulo', compact('submodulo', 'sedes', 'modulos'));
    }

    public function update(Request $request, SubModulo $submodulo)
    {
        try {
            Log::info('Iniciando atualização de submodulo - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;

            // Verificar se o secretário pode editar este submodulo
            if ($isSecretario && $submodulo->sede_id != $authSedeId) {
                Log::warning('Secretário tentou atualizar submodulo de sede diferente:', [
                    'user_id' => $authUser->id,
                    'submodulo_id' => $submodulo->id,
                    'sede_id_submodulo' => $submodulo->sede_id,
                    'sede_id_autorizada' => $authSedeId
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não tem permissão para editar este submodulo.']);
            }

            $validationRules = [
                'nome' => 'required|string|max:255',
                'descricao' => 'required|string',
                'status' => 'required|string|in:ativo,inativo',
                'sede_id' => 'required|exists:sedes,id',
                'modulo_id' => 'required|exists:modulos,id',
            ];

            $validated = $request->validate($validationRules);

            // Para secretários, garantir que a sede continue sendo a deles
            if ($isSecretario) {
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou atualizar submodulo para sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->withErrors(['sede_id' => 'Você só pode atualizar submódulos para sua sede.'])
                        ->withInput();
                }
            }

            Log::info('Dados validados com sucesso:', $validated);

            $submoduloData = [
                'nome' => $validated['nome'],
                'descricao' => $validated['descricao'],
                'status' => $validated['status'],
                'sede_id' => $isSecretario ? $authSedeId : $validated['sede_id'],
                'modulo_id' => $validated['modulo_id'],
            ];

            Log::info('Dados preparados para atualização:', $submoduloData);

            $submodulo->update($submoduloData);
            Log::info('Submodulo atualizado com sucesso:', ['submodulo' => $submodulo->toArray()]);

            return Redirect::route('admin.menu.submodulo.index')
                ->with('success', 'Submodulo ' . $submodulo->nome . ' atualizado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar submodulo:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao atualizar o submodulo: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(SubModulo $submodulo)
    {
        try {
            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;

            // Verificar se o secretário pode excluir este submodulo
            if ($isSecretario && $submodulo->sede_id != $authUser->sede_id) {
                Log::warning('Secretário tentou excluir submodulo de sede diferente:', [
                    'user_id' => $authUser->id,
                    'submodulo_id' => $submodulo->id,
                    'sede_id_submodulo' => $submodulo->sede_id,
                    'sede_id_autorizada' => $authUser->sede_id
                ]);
                return Redirect::back()->withErrors(['error' => 'Você não tem permissão para excluir este submodulo.']);
            }

            // Verificar se existem turmas associadas
            if ($submodulo->turmas()->count() > 0) {
                Log::warning('Tentativa de excluir submodulo com turmas associadas:', [
                    'submodulo_id' => $submodulo->id,
                    'turmas_count' => $submodulo->turmas()->count()
                ]);
                return Redirect::back()->withErrors(['error' => 'Não é possível excluir um submodulo que possui turmas associadas.']);
            }

            $nomeSubmodulo = $submodulo->nome;
            $submodulo->delete();

            Log::info('Submodulo excluído com sucesso:', [
                'submodulo_id' => $submodulo->id,
                'nome' => $nomeSubmodulo
            ]);

            return Redirect::route('admin.menu.submodulo.index')
                ->with('success', 'Submodulo ' . $nomeSubmodulo . ' excluído com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir submodulo:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao excluir o submodulo: ' . $e->getMessage()]);
        }
    }
}
