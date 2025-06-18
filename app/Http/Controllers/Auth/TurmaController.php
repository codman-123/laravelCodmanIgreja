<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Turma;
use App\Models\User;
use App\Models\Sede;
use App\Models\Submodulo;
use Illuminate\Http\Request;

class TurmaController extends Controller
{
    public function index(Request $request)
    {
        $query = Turma::query();

        if ($request->has('search')) {
            $search = $request->search;
            $searchType = $request->search_type ?? 'nome';

            if ($searchType === 'id') {
                $query->where('id', $search);
            } else {
                $query->where('nome', 'like', "%{$search}%");
            }
        }

        $turmas = $query->with(['professor', 'sede', 'submodulo'])->paginate(10);
        return view('admin.menu.academico.turma', compact('turmas'));
    }

    public function create()
    {
        $professores = User::where('nivel_acesso_id', 3)->get();
        $sedes = Sede::all();
        $submodulos = Submodulo::all();
        return view('admin.menu.academico.turma.create', compact('professores', 'sedes', 'submodulos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'professor_id' => 'required|exists:users,id',
            'sede_id' => 'required|exists:sedes,id',
            'capacidade' => 'required|integer|min:1',
            'horario_inicio' => 'required',
            'horario_fim' => 'required',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after:data_inicio',
            'submodulo_id' => 'required|exists:submodulos,id',
            'status' => 'required|in:ativa,inativa'
        ]);

        Turma::create($validated);

        return redirect()->route('admin.menu.turma.index')
            ->with('success', 'Turma criada com sucesso!');
    }

    public function edit(Turma $turma)
    {
        $professores = User::where('nivel_acesso_id', 3)->get();
        $sedes = Sede::all();
        $submodulos = Submodulo::all();
        return view('admin.menu.academico.turma.edit', compact('turma', 'professores', 'sedes', 'submodulos'));
    }

    public function update(Request $request, Turma $turma)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'professor_id' => 'required|exists:users,id',
            'sede_id' => 'required|exists:sedes,id',
            'capacidade' => 'required|integer|min:1',
            'horario_inicio' => 'required',
            'horario_fim' => 'required',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after:data_inicio',
            'submodulo_id' => 'required|exists:submodulos,id',
            'status' => 'required|in:ativa,inativa'
        ]);

        $turma->update($validated);

        return redirect()->route('admin.menu.turma.index')
            ->with('success', 'Turma atualizada com sucesso!');
    }

    public function destroy(Turma $turma)
    {
        $turma->delete();
        return redirect()->route('admin.menu.turma.index')
            ->with('success', 'Turma excluída com sucesso!');
    }
} 