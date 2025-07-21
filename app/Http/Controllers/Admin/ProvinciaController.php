<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provincia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ProvinciaController extends Controller
{
    //
      public function index()
      {
          $provincias = Provincia::all();
          return view('admin.menu.provincia.index', compact('provincias'));
      }

      public function create()
      {
          return view('provincias.create');
      }

      public function store(Request $request)
      {
          try {
              $validated = $request->validate([
                  'nome' => 'required|string|max:255',
                  'sigla' => 'required|string|max:10',
              ]);

              Provincia::create($validated);

              return Redirect::route('admin.menu.provincia.index')->with('success', 'Província foi criada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao criar a província: ' . $e->getMessage()])->withInput();
          }
      }

      public function edit(Provincia $provincia)
      {
          return view('components.provincia.atualizar_provincia', compact('provincia'));
      }

      public function update(Request $request, Provincia $provincia)
      {
          try {
              $validated = $request->validate([
                  'nome' => 'required|string|max:255',
                  'sigla' => 'required|string|max:10',
              ]);

              $provincia->update($validated);

              return Redirect::route('admin.menu.provincia.index')->with('success', 'Província foi atualizada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a província: ' . $e->getMessage()])->withInput();
          }
      }

      public function destroy(Provincia $provincia)
      {
          try {
              $provincia->forceDelete();
              return Redirect::route('admin.menu.provincia.index')->with('success', 'Província foi deletada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->with('error', 'Erro ao excluir a província: ' . $e->getMessage());
          }
      }
}
