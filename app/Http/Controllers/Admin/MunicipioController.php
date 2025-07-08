<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Municipio;
use App\Models\Provincia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class MunicipioController extends Controller
{
    //
    public function index(Request $request)
    {

        $provincias = Provincia::all();
        $query = Municipio::query();
        if ($request->has('provincia_id') && $request->provincia_id) {
            $query->where('provincia_id', $request->provincia_id);
        }
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $searchType = $request->input('search_type', 'name');

            if ($searchType === 'id') {
                $query->where('id', $search);
            } else {
                $query->where('nome', 'like', '%' . $search . '%');
            }
        }
        $municipios = $query->with('provincia')->get();

        return view('admin.menu.municipio.index', compact('provincias', 'municipios'));
    }

    public function create()
    {
        $provincias = Provincia::all();
        return view('admin.menu.municipio.create', compact('provincias'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255',
                'provincia_id' => 'required|exists:provincias,id',
            ]);

            Municipio::create($validated);

            return Redirect::route('admin.menu.municipio.index')->with('success', 'Município foi criado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Erro ao criar o município: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Municipio $municipio)
    {
        $provincias = Provincia::all();
        return view('admin.menu.municipio.edit', compact('municipio', 'provincias'));
    }

    public function update(Request $request, Municipio $municipio)
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255',
                'provincia_id' => 'required|exists:provincias,id',
            ]);

            $municipio->update($validated);

            return Redirect::route('admin.menu.municipio.index')->with('success', 'Município foi atualizado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Erro ao atualizar o município: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Municipio $municipio)
    {
        try {
            $municipio->forceDelete();
            return Redirect::route('admin.menu.municipio.index')->with('success', 'Município foi deletado com sucesso!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Erro ao excluir o município: ' . $e->getMessage());
        }
    }
}
