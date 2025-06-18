<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Municipio;
use App\Models\User;
use App\Models\Sede;
use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $searchType = $request->input('search_type', 'name');

            if ($searchType === 'id') {
                $query->where('id', $search);
            } elseif ($searchType === 'name') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('s_nome', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'email') {
                $query->where('email', 'like', "%{$search}%");
            }
        }

        $usuarios = $query->get();
        $niveisAcesso = NivelAcesso::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario', compact('usuarios', 'niveisAcesso', 'municipios'));
    }

    public function create()
    {
        $niveisAcesso = NivelAcesso::whereIn('id', [1, 2, 3, 4])->get();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.create', compact('niveisAcesso', 'municipios'));
    }

    public function getNiveisAcesso(Request $request)
    {
        $dataNascimento = $request->input('data_nascimento');
        $idade = \Carbon\Carbon::parse($dataNascimento)->age;

        if ($idade < 18) {
            // Se menor de 18, retorna apenas o nível de aluno (id 4)
            $niveisAcesso = NivelAcesso::where('id', 4)->get();
        } else {
            // Se maior de 18, retorna todos os níveis
            $niveisAcesso = NivelAcesso::whereIn('id', [1, 2, 3, 4])->get();
        }

        return response()->json($niveisAcesso);
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando criação de usuário - Dados recebidos:', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:25',
                'sobrenome' => 'required|string|max:25',
                'email' => 'required|string|email|max:255|unique:users,email',
                'municipio_id' => 'nullable|integer|exists:municipios,id',
                'genero' => 'nullable|string|in:Masculino,Feminino',
                'data_nascimento' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    function ($attribute, $value, $fail) use ($request) {
                        $dataNascimento = \Carbon\Carbon::parse($value);
                        $idade = $dataNascimento->age;
                        $nivelAcesso = $request->input('nivel_acesso_id');
                        
                        // IDs dos níveis de acesso que precisam ter 18+ anos
                        $niveisMaioresIdade = [1, 2, 3]; // 1=admin, 2=secretário, 3=professor
                        
                        if (in_array($nivelAcesso, $niveisMaioresIdade)) {
                            if ($idade < 18) {
                                $fail('Professores, secretários e administradores devem ter pelo menos 18 anos de idade.');
                            }
                        } else {
                            // Para alunos (nível 4)
                            if ($idade < 5) {
                                $fail('Alunos devem ter pelo menos 5 anos de idade.');
                            }
                        }
                    },
                ],
                'telefone' => 'required|string|max:9',
                'bi' => 'required|string|max:15',
                'status' => 'required|string|in:ativo,inativo',
                'nivel_acesso_id' => 'required|integer|exists:nivel_acessos,id',
                'password' => 'required|string|min:8|confirmed',
            ]);

            Log::info('Dados validados com sucesso:', $validated);

            // Preparar dados para criação
            $userData = [
                'name' => $validated['name'],
                'sobrenome' => $validated['sobrenome'],
                'email' => $validated['email'],
                'municipio_id' => $validated['municipio_id'],
                'genero' => $validated['genero'],
                'data_nascimento' => date('Y-m-d', strtotime($validated['data_nascimento'])),
                'telefone' => $validated['telefone'],
                'bi' => $validated['bi'],
                'status' => $validated['status'],
                'nivel_acesso_id' => $validated['nivel_acesso_id'],
                'password' => Hash::make($validated['password'])
            ];

            Log::info('Dados preparados para criação:', $userData);

            try {
                $user = User::create($userData);
                Log::info('Usuário criado com sucesso:', ['user' => $user->toArray()]);
            } catch (\Exception $e) {
                Log::error('Erro ao criar usuário no banco:', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }

            if (!$user) {
                throw new \Exception('Falha ao criar usuário - retorno nulo');
            }

            return Redirect::route('admin.menu.usuario.index')
                ->with('success', 'Usuário ' . $user->name . ' criado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar usuário:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->withErrors(['error' => 'Erro ao criar o usuário: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(User $usuario)
    {
        $sedes = Sede::all();
        $niveisAcesso = NivelAcesso::all();
        $municipios = Municipio::with('provincia')->get();
        return view('components.usuario.usuario.atualizar_usuario', compact('usuario', 'niveisAcesso', 'municipios'));
    }

    public function update(Request $request, User $usuario)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:25',
                'sobrenome' => 'required|string|max:25',
                'email' => 'required|string|email|max:255|unique:users,email,'.$usuario->id,
                'municipio_id' => 'nullable|integer|exists:municipios,id',
                'data_nascimento' => [
                    'nullable',
                    'date',
                    'before_or_equal:today',
                    function ($attribute, $value, $fail) use ($request, $usuario) {
                        if ($value) {
                            $dataNascimento = \Carbon\Carbon::parse($value);
                            $idade = $dataNascimento->age;
                            $nivelAcesso = $request->input('nivel_acesso_id', $usuario->nivel_acesso_id);
                            
                            // IDs dos níveis de acesso que precisam ter 18+ anos
                            $niveisMaioresIdade = [1, 2, 3]; // 1=admin, 2=secretário, 3=professor
                            
                            if (in_array($nivelAcesso, $niveisMaioresIdade)) {
                                if ($idade < 18) {
                                    $fail('Professores, secretários e administradores devem ter pelo menos 18 anos de idade.');
                                }
                            } else {
                                // Para alunos (nível 4)
                                if ($idade < 5) {
                                    $fail('Alunos devem ter pelo menos 5 anos de idade.');
                                }
                            }
                        }
                    },
                ],
                'genero' => 'nullable|string|in:Masculino,Feminino',
                'telefone' => 'required|string|max:9',
                'bi' => 'required|string|max:15',
                'status' => 'required|string|in:ativo,inativo',
                'nivel_acesso_id' => 'required|integer|exists:nivel_acessos,id',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            // Manter a data de nascimento original se não for fornecida uma nova
            if (empty($validated['data_nascimento'])) {
                $validated['data_nascimento'] = $usuario->data_nascimento;
            } else {
                $validated['data_nascimento'] = date('Y-m-d', strtotime($validated['data_nascimento']));
            }

            // Converter status para o formato correto
            $validated['status'] = $validated['status'];

            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $usuario->update($validated);

            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário atualizado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao atualizar o usuário: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(User $usuario)
    {
        try {
            $usuario->forceDelete(); // Força a exclusão permanente
            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário excluído com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao excluir o usuário: ' . $e->getMessage()]);
        }
    }

    // Novo método para buscar a província via AJAX
    public function getProvincia($municipio_id)
    {
        $municipio = Municipio::with('provincia')->findOrFail($municipio_id);
        return response()->json([
            'provincia' => $municipio->provincia ? $municipio->provincia->nome : 'N/A'
        ]);
    }
}

