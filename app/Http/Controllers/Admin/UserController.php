<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Municipio;
use App\Models\NivelAcademico;
use App\Models\User;
use App\Models\Sede;
use App\Models\NivelAcesso;
use App\Models\Turma;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $query = User::query()->where('nivel_acesso_id', 3);
        $query = User::query();

        // Filter users by sede_id for secretários
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar usuários:', [
                 'user_id' => $authUser->id
                ]);
                return Redirect::back()->with('error', 'Você não está associado a nenhuma sede.');
            }
            $query->where('sede_id', $authUser->sede_id);
            Log::info('Filtrando usuários para secretário:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id

            ]);
        }

        // Apply search filters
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
        $type = "utilizador";
        $usuarios = $query->get();
        Log::info('Usuários recuperados:', ['count' => $usuarios->count(), 'user_ids' => $usuarios->pluck('id')->toArray()]);

        $niveisAcesso = NivelAcesso::all();
        $sedes = Sede::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario', compact("type",'usuarios', 'niveisAcesso', 'municipios', 'sedes','niveisAcademicos'));
    }

    public function create()
    {
        $niveisAcesso = NivelAcesso::whereIn('id', [1, 2, 3, 4])->get();
        $municipios = Municipio::with('provincia')->get();
        $sedes = Sede::all();
        return view('admin.menu.usuario.create', compact('niveisAcesso', 'municipios', 'sedes'));
    }

    public function getNiveisAcesso(Request $request)
    {
        $dataNascimento = $request->input('data_nascimento');
        $idade = \Carbon\Carbon::parse($dataNascimento)->age;

        if ($idade < 18) {
            $niveisAcesso = NivelAcesso::where('id', 4)->get();
        } else {
            $niveisAcesso = NivelAcesso::whereIn('id', [1, 2, 3, 4])->get();
        }

        return response()->json($niveisAcesso);
    }

    public function store(Request $request)
    {
        try {
            Log::info('Iniciando criação de usuário - Dados recebidos:', $request->all());

            $authUser = Auth::user();
            $isSecretario = $authUser->nivel_acesso_id == 2;
            $authSedeId = $authUser->sede_id;
            $siloeSede = Sede::where('nome', 'Siloé')->first();
            $isSiloeSede = $siloeSede && $authSedeId == $siloeSede->id;

            $validationRules = [
                'name' => 'required|string|max:25',
                'foto_perfil'=>'image|mimes:jpeg,png,jpg|max:4096|nullable',
                'sobrenome' => 'required|string|max:25',
                'email' => 'required|string|email|max:255|unique:users,email',
                'municipio_id' => 'nullable|integer|exists:municipios,id',
                'genero' => 'nullable|string|in:Masculino,Feminino',
                'nivel_academico_id' => 'nullable|integer|exists:nivel_academicos,id',
                'data_nascimento' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                    function ($attribute, $value, $fail) use ($request) {
                        $dataNascimento = \Carbon\Carbon::parse($value);
                        $idade = $dataNascimento->age;
                        $nivelAcesso = $request->input('nivel_acesso_id');

                        $niveisMaioresIdade = [1, 2, 3];

                        if (in_array($nivelAcesso, $niveisMaioresIdade)) {
                            if ($idade < 18) {
                                $fail('Professores, secretários e administradores devem ter pelo menos 18 anos de idade.');
                            }
                        } else {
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
            ];

            if ($isSecretario && $isSiloeSede) {
                $sedeId = $siloeSede->id;
            } elseif ($isSecretario) {
                $validationRules['sede_id'] = 'required|integer|exists:sedes,id';
                $validated = $request->validate($validationRules);
                if ($validated['sede_id'] != $authSedeId) {
                    Log::warning('Secretário tentou criar usuário em sede diferente:', [
                        'user_id' => $authUser->id,
                        'sede_id_submetida' => $validated['sede_id'],
                        'sede_id_autorizada' => $authSedeId
                    ]);
                    return Redirect::back()
                        ->with('error', 'Você só pode criar usuários na sua sede.')
                        ->withInput();
                }
                $sedeId = $authSedeId;
            } else {
                $validationRules['sede_id'] = 'required|integer|exists:sedes,id';
                $sedeId = $request->input('sede_id');
            }

            $validated = $request->validate($validationRules);

            Log::info('Dados validados com sucesso:', $validated);

            $userData = [
                'name' => $validated['name'],
                'foto_perfil' => $validated['foto_perfil'] ?? null,
                'sobrenome' => $validated['sobrenome'],
                'email' => $validated['email'],
                'municipio_id' => $validated['municipio_id'],
                'nivel_academico_id' => $validated['nivel_academico_id'],
                'genero' => $validated['genero'],
                'data_nascimento' => date('Y-m-d', strtotime($validated['data_nascimento'])),
                'telefone' => $validated['telefone'],
                'bi' => $validated['bi'],
                // Forçar status inativo para alunos
                'status' => $validated['nivel_acesso_id'] == 4 ? 'inativo' : $validated['status'],
                'nivel_acesso_id' => $validated['nivel_acesso_id'],
                'sede_id' => $sedeId,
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
                throw new \Exception('Falha ao criar usuário');
            }

            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário foi criado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar usuário:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()
                ->with('error', 'Erro ao criar o usuário: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(User $usuario)
    {
        $sedes = Sede::all();
        $niveisAcesso = NivelAcesso::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('components.usuario.usuario.atualizar_usuario', compact('usuario', 'niveisAcesso', 'municipios', 'sedes', 'niveisAcademicos'));
    }

    public function update(Request $request, User $usuario)
    {
        try {
            Log::info('Iniciando atualização de usuário - Dados recebidos:', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:25',
                'sobrenome' => 'required|string|max:25',
                'foto_perfil'=>'nullable|max:4096|image|mimes:jpeg,png,jpg',
                'email' => 'required|string|email|max:255|unique:users,email,'.$usuario->id,
                'municipio_id' => 'nullable|integer|exists:municipios,id',
                'sede_id' => 'nullable|integer|exists:sedes,id',
                'nivel_academico_id' => 'nullable|integer|exists:nivel_academicos,id',
                'data_nascimento' => [
                    'nullable',
                    'date',
                    'before_or_equal:today',
                    function ($attribute, $value, $fail) use ($request, $usuario) {
                        if ($value) {
                            $dataNascimento = \Carbon\Carbon::parse($value);
                            $idade = $dataNascimento->age;
                            $nivelAcesso = $request->input('nivel_acesso_id', $usuario->nivel_acesso_id);

                            $niveisMaioresIdade = [1, 2, 3];

                            if (in_array($nivelAcesso, $niveisMaioresIdade)) {
                                if ($idade < 18) {
                                    $fail('Professores, secretários e administradores devem ter pelo menos 18 anos de idade.');
                                }
                            } else {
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

            Log::info('Dados validados com sucesso:', $validated);

            if (empty($validated['data_nascimento'])) {
                $validated['data_nascimento'] = $usuario->data_nascimento;
            } else {
                $validated['data_nascimento'] = date('Y-m-d', strtotime($validated['data_nascimento']));
            }

            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            Log::info('Dados antes da atualização:', [
                'status' => $usuario->status,
                'sede_id' => $usuario->sede_id,
                'novo_status' => $validated['status'],
                'novo_sede_id' => $validated['sede_id']
            ]);

            $usuario->update($validated);

            $updatedUser = User::find($usuario->id);
            Log::info('Usuário atualizado com sucesso:', ['user' => $updatedUser->toArray()]);

            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário foi atualizado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar usuário:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'Erro ao atualizar o usuário: ' . $e->getMessage())->withInput();
        }
    }

    public function showeditarPerfil(string $id){
        $user = User::find($id);
        return view('users.perfil',compact('user'));
    }

    public function editarPerfil(Request $request,string $id){
        
        $usuario = User::find($id);
        
        $validated = $request->validate([
            'name' => 'nullable|string|max:25|bail',
            'sobrenome' => 'nullable|string|max:25|bail',
            'foto_perfil'=>'nullable|max:4096|image|mimes:jpeg,png,jpg|bail',
            'email' => [
                "nullable",
                "email",
                "bail",
                ValidationRule::unique('users','email')->ignore($request->route("user")),
            ],
            'nivel_academico_id' => 'nullable|integer|exists:nivel_academicos,id|bail',
            'data_nascimento' => [
                'nullable',
                "bail",
                'date',
                'before_or_equal:today',
            ],
            "telefone" => "nullable|size:9|bail",
            "bi" => "nullable|size:15|bail",
            "password" => "nullable|min:8|bail",
            "confirme_password" => "nullable|same:password|bail",
        ],[
            "email.unique" => "Este Email já Existe",
            "bi.size" => "O bi deve ter 15 caracteres",
            "telefone.size" => "O telefone deve ter 9 dígitos",
            "password.min" => "A password deve ter 8 caracteres",
            "confirme_password.same" => "As palavras passes não são iguais",
        ]);
        if($request->has("foto_perfil") && $request->foto_perfil != null && $request->foto_perfil != "" ){
            $validated["foto_perfil"]=  $request->foto_perfil->store('users/foto_perfil','public');
        }
        $data = array_filter($validated, fn ($value) => $value !== "" && $value !== null);
        
        $usuario->update($data);
        return back();
    }

    public function destroy(User $usuario)
    {
        try {
            $usuario->forceDelete();
            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário foi deletado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Erro ao excluir o usuário: ' . $e->getMessage());
        }
    }

    public function getProvincia($municipio_id)
    {
        $municipio = Municipio::with('provincia')->findOrFail($municipio_id);
        return response()->json([
            'provincia' => $municipio->provincia ? $municipio->provincia->nome : 'N/A'
        ]);
    }

    public function professores(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $query = User::query()->where('nivel_acesso_id', 3);

        // Filtrar por sede se for secretário
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar professores:', [
                 'user_id' => $authUser->id
                ]);
                return Redirect::back()->with('error', 'Você não está associado a nenhuma sede.');
            }
            $query->where('sede_id', $authUser->sede_id);
            Log::info('Filtrando professores para secretário:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id
            ]);
        }

        // Filtros de busca
        if ($search = $request->input('search')) {
            $searchType = $request->input('searchType', 'name');

            if ($searchType === 'id') {
                $query->where('id', $search);
            } elseif ($searchType === 'name') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'email') {
                $query->where('email', 'like', "%{$search}%");
            }
        }

        $professores = $query->get();
        Log::info('Professores recuperados:', ['count' => $professores->count(), 'user_ids' => $professores->pluck('id')->toArray()]);
        $usuarios = User::whereNivelAcessoId(3)->get();
         if(Auth::user()->nivel_acesso_id === 2){
            $usuarios = User::whereSedeId(Auth::user()->sede_id)->whereNivelAcessoId(3)->get();
        }
        $type = "Formador";
        $niveisAcesso = NivelAcesso::all();
        $sedes = Sede::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario',compact("type",'usuarios', 'niveisAcesso', 'municipios', 'sedes','niveisAcademicos'));
       
    }

    public function alunos(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $isProfessor = $authUser->nivel_acesso_id == 3;
        $query = User::query()->where('nivel_acesso_id', 4);

        // Exibir apenas alunos com matrícula ativa
        $query->whereHas('matriculas', function ($q) {
            $q->where('status', 'ativo');
        });

        // Filtrar por sede se for secretário
        if ($isSecretario) {
            if (!$authUser->sede_id) {
                Log::warning('Secretário sem sede_id atribuído tentou visualizar alunos:', [
                 'user_id' => $authUser->id
                ]);
                return Redirect::back()->with('error', 'Você não está associado a nenhuma sede.');
            }
            $query->where('sede_id', $authUser->sede_id);
            Log::info('Filtrando alunos para secretário:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id
            ]);
        }

        // Filtrar por turmas e sede se for professor
        if ($isProfessor) {
            if (!$authUser->sede_id) {
                Log::warning('Professor sem sede_id atribuído tentou visualizar alunos:', [
                 'user_id' => $authUser->id
                ]);
                return Redirect::back()->with('error', 'Você não está associado a nenhuma sede.');
            }

            // Buscar turmas do professor
            $turmasProfessor = Turma::where('user_id', $authUser->id)->pluck('id');
            
            if ($turmasProfessor->isEmpty()) {
                Log::warning('Professor sem turmas atribuídas tentou visualizar alunos:', [
                 'user_id' => $authUser->id
                ]);
                return Redirect::back()->with('error', 'Você não está associado a nenhuma turma.');
            }

            // Filtrar alunos que estão matriculados nas turmas do professor e na mesma sede
            $query->where('sede_id', $authUser->sede_id)
                  ->whereHas('matriculas', function ($q) use ($turmasProfessor) {
                      $q->whereIn('turma_id', $turmasProfessor)
                        ->where('status', 'ativo');
                  });

            Log::info('Filtrando alunos para professor:', [
                'user_id' => $authUser->id,
                'sede_id' => $authUser->sede_id,
                'turmas_ids' => $turmasProfessor->toArray()
            ]);
        }

        // Filtros de busca
        if ($search = $request->input('search')) {
            $searchType = $request->input('searchType', 'name');

            if ($searchType === 'id') {
                $query->where('id', $search);
            } elseif ($searchType === 'name') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'email') {
                $query->where('email', 'like', "%{$search}%");
            }
        }

        $alunos = $query->paginate(10);
        Log::info('Alunos recuperados:', ['count' => $alunos->count(), 'user_ids' => $alunos->pluck('id')->toArray()]);

        $usuarios = User::has('matriculas')->whereNivelAcessoId(4)->get();
        if(Auth::user()->nivel_acesso_id === 2){
            $usuarios = User::has('matriculas')->whereSedeId(Auth::user()->sede_id)->whereNivelAcessoId(4)->get();
        }
        $type = "Aluno";
        $niveisAcesso = NivelAcesso::all();
        $sedes = Sede::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario',compact("type",'usuarios', 'niveisAcesso', 'municipios', 'sedes','niveisAcademicos'));
    }

    /**
     * Método específico para professores visualizarem seus alunos
     */
    public function meusAlunos(Request $request)
    {
        $authUser = Auth::user();
        
        // Verificar se é professor
        if ($authUser->nivel_acesso_id != 3) {
            return Redirect::back()->with('error', 'Acesso negado. Apenas professores podem acessar esta página.');
        }

        if (!$authUser->sede_id) {
            return Redirect::back()->with('error', 'Você não está associado a nenhuma sede.');
        }

        // Buscar turmas do professor
        $turmasProfessor = Turma::where('user_id', $authUser->id)->pluck('id');
        
        if ($turmasProfessor->isEmpty()) {
            return Redirect::back()->with('error', 'Você não está associado a nenhuma turma.');
        }

        // Buscar alunos das turmas do professor
        $query = User::where('nivel_acesso_id', 4)
                    ->where('sede_id', $authUser->sede_id)
                    ->whereHas('matriculas', function ($q) use ($turmasProfessor, $request) {
                        $q->where('status', 'ativo');
                        if ($request->filled('turma_id')) {
                            $q->where('turma_id', $request->turma_id);
                        } else {
                            $q->whereIn('turma_id', $turmasProfessor);
                        }
                    })
                    ->with(['matriculas.turma', 'municipio.provincia']);

        // Filtros de busca
        if ($search = $request->input('search')) {
            $searchType = $request->input('searchType', 'name');

            if ($searchType === 'id') {
                $query->where('id', $search);
            } elseif ($searchType === 'name') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sobrenome', 'like', "%{$search}%");
                });
            } elseif ($searchType === 'email') {
                $query->where('email', 'like', "%{$search}%");
            }
        }

        $alunos = $query->paginate(15);

        // Buscar informações das turmas para exibição
        $turmas = Turma::whereIn('id', $turmasProfessor)->get();

        return view('admin.menu.usuario.meus_alunos', compact('alunos', 'turmas', 'authUser'));
    }

    public function alunos_nao_matriculados(){
        $usuarios = User::doesntHave('matriculas')->whereNivelAcessoId(4)->get();
        if(Auth::user()->nivel_acesso_id === 2){
            $usuarios = User::doesntHave('matriculas')->whereSedeId(Auth::user()->sede_id)->whereNivelAcessoId(4)->get();
        }
        $type = "Aluno Não Matriculados";
        $niveisAcesso = NivelAcesso::all();
        $sedes = Sede::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario',compact("type",'usuarios', 'niveisAcesso', 'municipios', 'sedes','niveisAcademicos'));
    }

    public function secretarios(){
        $usuarios = User::whereNivelAcessoId('2')->get();
       $type = "Secretário"; 
        $niveisAcesso = NivelAcesso::all();
        $sedes = Sede::all();
        $niveisAcademicos = NivelAcademico::all();
        $municipios = Municipio::with('provincia')->get();
        return view('admin.menu.usuario.usuario',compact('type','usuarios', 'niveisAcesso', 'municipios', 'sedes','niveisAcademicos'));
    }
}
