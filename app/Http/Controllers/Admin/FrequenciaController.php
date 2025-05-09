<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frequencia;
use App\Models\Turma;
use App\Models\Aluno;
use App\Models\Sede;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FrequenciaController extends Controller
{
    //
      public function index()
      {
        $frequencias = Frequencia::all();
        $turmas = Turma::all();
        $alunos = Aluno::all();
        $sedes = Sede::all();
        $cursos = Curso::all();
        return view('admin.menu.frequencia.frequencia', compact('frequencias', 'turmas', 'alunos', 'sedes', 'cursos'));
      }

      public function create()
      {
        $turmas = Turma::all();
        $alunos = Aluno::all();
        $sedes = Sede::all();
        $cursos = Curso::all();
        return view('admin.menu.frequencia.create', compact('frequencias', 'turmas', 'alunos', 'sedes', 'cursos'));
      }

      public function store(Request $request)
      {
          try {
              $validated = $request->validate([
                    'turma_id' => 'required|exists:turmas,id',
                    'aluno_id' => 'required|exists:alunos,id',
                    'sede_id' => 'required|exists:sedes,id',
                    'data' => 'required|date',
                    'hora_entrada' => 'nullable|required|date_format:H:i',
                    'hora_saida' => 'nullable|required|date_format:H:i',
                    'observacoes' => 'nullable|string|max:255',
                    'status' => 'required|string|in:Presente,Ausente,Justificada',
              ]);
                $validated['status'] = match ($validated['status']) {
                    'Presente' => 0,
                    'Ausente' => 1,
                    'Justificada' => 2,
                };
              Frequencia::create($validated);

              return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequencia criada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao criar a província: ' . $e->getMessage()])->withInput();
          }
      }

      public function edit(Frequencia $frequencia)
      {
        $turmas = Turma::all();
        $alunos = Aluno::all();
        $sedes = Sede::all();
        $cursos = Curso::all();
        return view('components.fequencia.atualizar_fequencia',compact('frequencia', 'turmas', 'alunos', 'sedes', 'cursos'));
      }

      public function update(Request $request, Frequencia $frequencia)
      {
          try {
              $validated = $request->validate([
                'turma_id' => 'required|exists:turmas,id',
                'aluno_id' => 'required|exists:alunos,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date',
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'observacoes' => 'nullable|string|max:255',
                'status' => 'required|string|in:Presente,Ausente,Justificada',
              ]);
              $validated['status'] = match ($validated['status']) {
                'Presente' => 0,
                'Ausente' => 1,
                'Justificada' => 2,
            };

              $frequencia->update($validated);

              return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequencia atualizada com sucesso!');
          } catch (\Exception $e) {
              return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a Frequencia: ' . $e->getMessage()])->withInput();
          }
      }

      public function destroy(Frequencia $frequencia)
        {
            $frequencia->delete();
            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequencia excluída com sucesso!');
        }
}
