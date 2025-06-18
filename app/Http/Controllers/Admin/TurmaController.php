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
    public function index(Request $request)
    {
        $search = $request->input('search');
        $searchType = $request->input('search_type', 'nome');
        
        $turmas = Turma::when($search, function ($query) use ($search, $searchType) {
            if ($searchType === 'id') {
                $query->where('id', $search);
            } else {
                $query->where('nome', 'like', "%{$search}%");
            }
        })->get();

        $sedes = Sede::where('status', 'ativo')->get();
        $submodulos = Submodulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo')->get();
        
        return view('admin.menu.academico.turma', compact('turmas', 'sedes', 'submodulos', 'professores'));    
    }

    public function create()
    {
        $sedes = Sede::where('status', 'ativo')->get();
        $submodulos = Submodulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo')->get();
        
        return view('admin.menu.academico.turma', compact('sedes', 'submodulos', 'professores'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                "nome" => "required|string|max:25",
                "capacidade" => "required|integer",
                'status' => 'required|string|in:ativo,inativo',
                "horario_inicio" => "required|date_format:H:i",
                "horario_fim" => "required|date_format:H:i",
                "data_inicio" => "required|date",
                "data_fim" => "required|date|after_or_equal:data_inicio",
                "sede_id" => "required|exists:sedes,id",
                "submodulo_id" => "required|exists:submodulos,id",
                "professor_id" => "required|exists:users,id",
            ]);

            Turma::create($validated);
            return Redirect::route('admin.menu.turma.index')->with('success', 'Turma criada com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao criar a turma: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Turma $turma)
    {
        $sedes = Sede::where('status', 'ativo')->get();
        $submodulos = Submodulo::with('modulo')->where('status', 'ativo')->get();
        $professores = User::whereHas('nivel_acesso', function($query) {
            $query->where('nome', 'professor');
        })->where('status', 'ativo')->get();
        
        return view('components.academico.turma.atualizar_turma', compact('turma', 'sedes', 'submodulos', 'professores'));
    }

    public function update(Request $request, Turma $turma)
    {
        try {
            $validated = $request->validate([
                "nome" => "required|string|max:25",
                "capacidade" => "required|integer",
                'status' => 'required|string|in:ativo,inativo',
                "horario_inicio" => "required|date_format:H:i",
                "horario_fim" => "required|date_format:H:i",
                "data_inicio" => "required|date",
                "data_fim" => "required|date|after_or_equal:data_inicio",
                "sede_id" => "required|exists:sedes,id",
                "submodulo_id" => "required|exists:submodulos,id",
                "professor_id" => "required|exists:users,id",
            ]);

            $turma->update($validated);
            return Redirect::route('admin.menu.turma.index')->with('success', 'Turma atualizada com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a turma: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Turma $turma)
    {
        $turma->delete();
        return Redirect::route('admin.menu.turma.index')->with('success', 'Turma excluída com sucesso!');
    }
}