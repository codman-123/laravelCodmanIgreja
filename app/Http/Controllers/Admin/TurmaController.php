<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use App\Models\Turma;
use App\Models\Submodulo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class TurmaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->nivel_acesso->nome === 'secretario') {
            // Se for secretário, pega apenas as turmas da sede dele
            $turmas = Turma::with(['professor' => function($query) {
                $query->whereHas('nivel_acesso', function($q) {
                    $q->where('nome', 'professor');
                })->where('status', 'ativo');
            }])
            ->whereHas('sede', function($query) use ($user) {
                $query->where('id', $user->sede_id);
            })
            ->get();
            
            $sedes = Sede::where('id', $user->sede_id)->where('status', 'ativo')->get();
            $submodulos = Submodulo::with('modulo')
                ->where('sede_id', $user->sede_id)
                ->where('status', 'ativo')
                ->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })
            ->where('sede_id', $user->sede_id)
            ->where('status', 'ativo')
            ->get();
        } else {
            // Se for admin, pega todas as turmas
            $turmas = Turma::with(['professor' => function($query) {
                $query->whereHas('nivel_acesso', function($q) {
                    $q->where('nome', 'professor');
                })->where('status', 'ativo');
            }])->get();
            
            $sedes = Sede::where('status', 'ativo')->get();
            $submodulos = Submodulo::with('modulo')->where('status', 'ativo')->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })->where('status', 'ativo')->get();
        }
        
        return view('admin.menu.academico.turma', compact('turmas', 'sedes', 'submodulos', 'professores'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->nivel_acesso->nome === 'secretario') {
            $sedes = Sede::where('id', $user->sede_id)->where('status', 'ativo')->get();
            $submodulos = Submodulo::where('sede_id', $user->sede_id)->where('status', 'ativo')->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })
            ->where('sede_id', $user->sede_id)
            ->where('status', 'ativo')
            ->get();
        } else {
            $sedes = Sede::where('status', 'ativo')->get();
            $submodulos = Submodulo::where('status', 'ativo')->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })->where('status', 'ativo')->get();
        }
        
        return view('admin.menu.turmas.create', compact('sedes', 'submodulos', 'professores'));
    }

    public function store(Request $request)
    {
        try {
            $user = auth()->user();
            
            $validated = $request->validate([
                'nome' => 'required|string|max:25',
                'capacidade' => 'required|integer',
                'status' => 'required|string|in:Em andamento,Iniciando,concluido',
                'data_inicio' => 'required|date',
                'data_fim' => 'required|date',
                'horario_inicio' => 'required|date_format:H:i',
                'horario_fim' => 'required|date_format:H:i',
                'sede_id' => [
                    'required',
                    'exists:sedes,id',
                    function ($attribute, $value, $fail) use ($user) {
                        if ($user->nivel_acesso->nome === 'secretario' && $value !== $user->sede_id) {
                            $fail('Você não tem permissão para criar turmas em outras sedes.');
                        }
                    },
                ],
                'submodulo_id' => [
                    'required',
                    'exists:submodulos,id',
                    function ($attribute, $value, $fail) use ($user) {
                        if ($user->nivel_acesso->nome === 'secretario') {
                            $submodulo = Submodulo::find($value);
                            if (!$submodulo || $submodulo->sede_id !== $user->sede_id) {
                                $fail('Você não tem permissão para usar submódulos de outras sedes.');
                            }
                        }
                    },
                ],
                'user_id' => [
                    'required',
                    'exists:users,id',
                    function ($attribute, $value, $fail) use ($user) {
                        $professor = User::find($value);
                        if (!$professor || !$professor->nivel_acesso || strtolower($professor->nivel_acesso->nome) !== 'professor') {
                            $fail('O usuário selecionado não é um professor.');
                        }
                        if ($user->nivel_acesso->nome === 'secretario' && $professor->sede_id !== $user->sede_id) {
                            $fail('Você não tem permissão para atribuir professores de outras sedes.');
                        }
                    },
                ],
            ]);

            $validated['status'] = $validated['status'];

            Turma::create($validated);
            return Redirect::route('admin.menu.turma.index')->with('success', 'Turma criada com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao criar a turma: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Turma $turma)
    {
        $user = auth()->user();
        
        // Verifica se o secretário tem permissão para editar esta turma
        if ($user->nivel_acesso->nome === 'secretario' && $turma->sede_id !== $user->sede_id) {
            return Redirect::route('admin.menu.turma.index')->with('error', 'Você não tem permissão para editar turmas de outras sedes.');
        }
        
        if ($user->nivel_acesso->nome === 'secretario') {
            $sedes = Sede::where('id', $user->sede_id)->where('status', 'ativo')->get();
            $submodulos = Submodulo::where('sede_id', $user->sede_id)->where('status', 'ativo')->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })
            ->where('sede_id', $user->sede_id)
            ->where('status', 'ativo')
            ->get();
        } else {
            $sedes = Sede::where('status', 'ativo')->get();
            $submodulos = Submodulo::where('status', 'ativo')->get();
            $professores = User::whereHas('nivel_acesso', function($query) {
                $query->where('nome', 'professor');
            })->where('status', 'ativo')->get();
        }
        
        return view('components.academico.turma.atualizar_turma', compact('turma', 'sedes', 'submodulos', 'professores'));
    }

    public function update(Request $request, Turma $turma)
    {
        try {
            $user = auth()->user();
            
            // Verifica se o secretário tem permissão para atualizar esta turma
            if ($user->nivel_acesso->nome === 'secretario' && $turma->sede_id !== $user->sede_id) {
                return Redirect::back()->with('error', 'Você não tem permissão para atualizar turmas de outras sedes.');
            }
            
            $validated = $request->validate([
                'nome' => 'required|string|max:25',
                'capacidade' => 'required|integer',
                'status' => 'required|string|in:Em andamento,Iniciando,concluido',
                'data_inicio' => 'required|date',
                'data_fim' => 'required|date',
                'horario_inicio' => 'required|date_format:H:i',
                'horario_fim' => 'required|date_format:H:i',
                'sede_id' => [
                    'required',
                    'exists:sedes,id',
                    function ($attribute, $value, $fail) use ($user) {
                        if ($user->nivel_acesso->nome === 'secretario' && $value !== $user->sede_id) {
                            $fail('Você não tem permissão para atualizar turmas para outras sedes.');
                        }
                    },
                ],
                'submodulo_id' => [
                    'required',
                    'exists:submodulos,id',
                    function ($attribute, $value, $fail) use ($user) {
                        if ($user->nivel_acesso->nome === 'secretario') {
                            $submodulo = Submodulo::find($value);
                            if (!$submodulo || $submodulo->sede_id !== $user->sede_id) {
                                $fail('Você não tem permissão para usar submódulos de outras sedes.');
                            }
                        }
                    },
                ],
                'user_id' => [
                    'required',
                    'exists:users,id',
                    function ($attribute, $value, $fail) use ($user) {
                        $professor = User::find($value);
                        if (!$professor || !$professor->nivel_acesso || strtolower($professor->nivel_acesso->nome) !== 'professor') {
                            $fail('O usuário selecionado não é um professor.');
                        }
                        if ($user->nivel_acesso->nome === 'secretario' && $professor->sede_id !== $user->sede_id) {
                            $fail('Você não tem permissão para atribuir professores de outras sedes.');
                        }
                    },
                ],
            ]);

            $validated['status'] = $validated['status'];

            $turma->update($validated);
            return Redirect::route('admin.menu.turma.index')->with('success', 'Turma atualizada com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a turma: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Turma $turma)
    {
        $user = auth()->user();
        
        // Verifica se o secretário tem permissão para excluir esta turma
        if ($user->nivel_acesso->nome === 'secretario' && $turma->sede_id !== $user->sede_id) {
            return Redirect::back()->with('error', 'Você não tem permissão para excluir turmas de outras sedes.');
        }
        
        $turma->delete();
        return Redirect::route('admin.menu.turma.index')->with('success', 'Turma excluída com sucesso!');
    }
};
