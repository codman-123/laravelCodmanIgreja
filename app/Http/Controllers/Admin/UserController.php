<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sede;
use App\Models\NivelAcesso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;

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
        $sedes = Sede::all();
        $niveisAcesso = NivelAcesso::all();

        return view('admin.menu.usuario.usuario', compact('usuarios', 'sedes', 'niveisAcesso'));
    }

    public function create()
    {
        $sedes = Sede::all();
        $niveisAcesso = NivelAcesso::all();
        return view('admin.menu.usuario.create', compact('sedes', 'niveisAcesso'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:25',
                's_nome' => 'required|string|max:25',
                'sobrenome' => 'required|string|max:25',
                'email' => 'required|string|email|max:25|unique:users,email',
                'endereco' => 'required|string|max:255',
                'nascimento' => 'required|date',
                'telefone' => 'required|string|max:9',
                'bi' => 'required|string|max:15',
                'status' => 'required|string|in:Ativo,Inativo',
                'tipo' => 'required|string|in:Presidente,Secretário,Professor,Aluno',
                'sede_id' => 'required|integer|exists:sedes,id',
                'nivel_acesso_id' => 'required|integer|exists:nivel_acessos,id',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Converter status para o formato do banco de dados (0 ou 1)
            $validated['status'] = $validated['status'] === 'Ativo' ? 1 : 0;
            $validated['password'] = Hash::make($validated['password']);

            User::create($validated);

            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário criado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao criar o usuário: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(User $usuario)
    {
        $sedes = Sede::all();
        $niveisAcesso = NivelAcesso::all();
        return view('components.usuario.usuario.atualizar_usuario', compact('usuario', 'sedes', 'niveisAcesso'));
    }

    public function update(Request $request, User $usuario)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:25',
                's_nome' => 'required|string|max:25',
                'sobrenome' => 'required|string|max:25',
                'email' => 'required|string|email|max:25|unique:users,email,'.$usuario->id,
                'endereco' => 'required|string|max:255',
                'nascimento' => 'required|date',
                'telefone' => 'required|string|max:9',
                'bi' => 'required|string|max:15',
                'status' => 'required|string|in:Ativo,Inativo',
                'tipo' => 'required|string|in:Presidente,Secretário,Professor,Aluno',
                'sede_id' => 'required|integer|exists:sedes,id',
                'nivel_acesso_id' => 'required|integer|exists:nivel_acessos,id',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            // Converter status para o formato do banco de dados (0 ou 1)
            $validated['status'] = $validated['status'] === 'Ativo' ? 1 : 0;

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
            
            $usuario->turmas()->delete();
            return Redirect::route('admin.menu.usuario.index')->with('success', 'Usuário excluído com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao excluir o usuário: ' . $e->getMessage()]);
        }
    }
}

