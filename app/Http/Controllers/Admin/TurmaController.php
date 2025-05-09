<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use App\Models\Turma;
use App\Models\Curso;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class TurmaController extends Controller
{
    //
      public function index()
      {
          $turmas = Turma::all();
          $sedes= Sede::all();
          $cursos = Curso::all();
          $professores = Professor::all();
          return view('admin.menu.academico.turma', compact('turmas','sedes','cursos','professores'));
      }

      public function create()
      {
        $sedes= Sede::all();
        $cursos = Curso::all();
        $professores = Professor::all();
        return view('admin.menu.turmas.create',compact('turmas','sedes','cursos','professores'));
      }

      public function store(Request $request)
      {
          try {
              $validated = $request->validate([
                  "nome" => "required|string|max:25",
                  "capacidade" => "required|integer",
                  'status' => 'required|string|in:Em andamento,Iniciando,concluido',
                  "horario_inicio" => "required|date_format:H:i",
                  "horario_fim" => "required|date_format:H:i",
                  "sede_id"=> "required|exists:sedes,id",
                  "curso_id"=> "required|exists:cursos,id",
                  "professor_id"=> "required|exists:users,id",
              ]);

              $validated['status'] = match ($validated['status']) {
                'Em andamento' => 0,
                'Iniciando' => 1,
                'concluido' => 2,
            };

              Turma::create($validated);
              return Redirect::route('admin.menu.turma.index')->with('success', 'Turma criada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao criar a província: ' . $e->getMessage()])->withInput();
          }
      }

      public function edit(Turma $turma)
      {
        $sedes= Sede::all();
        $cursos = Curso::all();
        $professores = Professor::all();
        return view('components.academico.turma.atualizar_turma', compact('turma', 'sedes', 'cursos', 'professores'));
      }

      public function update(Request $request, Turma $turma)
      {
          try {
              $validated = $request->validate([
                  "nome" => "required|string|max:25",
                  "capacidade" => "required|integer",
                  'status' => 'required|string|in:Em andamento,Iniciando,concluido',
                  "horario_inicio" => "nullable|required|date_format:H:i",
                  "horario_fim" => "nullable|required|date_format:H:i",
                  "sede_id"=> "required|exists:sedes,id",
                  "curso_id"=> "required|exists:cursos,id",
                  "professor_id"=> "required|exists:users,id",
              ]);
              $validated['status'] = match ($validated['status']) {
                'Em andamento' => 0,
                'Iniciando' => 1,
                'concluido' => 2,
            };
              $turma->update($validated);

              return Redirect::route('admin.menu.turma.index')->with('success', 'Turma atualizada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a Turma: ' . $e->getMessage()])->withInput();
          }
      }

      public function destroy(Turma $turma)
      {
          $turma->delete();
          return Redirect::route('admin.menu.turma.index')->with('success', 'Turma excluída com sucesso!');
      }
}
