<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use App\Models\Turma;
use App\Models\Submodulo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;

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
            $today = Carbon::today()->toDateString();
            $tomorrow = Carbon::tomorrow()->toDateString();
            $validated = $request->validate([
                "nome" => "required|string|max:25",
                "capacidade" => "required|integer",
                'status' => 'required|string|in:ativo,inativo',
                "horario_inicio" => [
                    "required",
                    "date_format:H:i",
                    function ($attribute, $value, $fail) {
                        $hour = (int) substr($value, 0, 2);
                        if ($hour < 7 || $hour > 18) {
                            $fail('A hora de início deve estar entre 07:00 até 18:00.');
                        }
                    },
                ],
                "horario_fim" => [
                    "required",
                    "date_format:H:i",
                    function ($attribute, $value, $fail) use ($request) {
                        $hour = (int) substr($value, 0, 2);
                        $start_hour = $request->input('horario_inicio');
                        if ($hour > 18 || ($hour == 18 && substr($value, 3, 2) != '00')) {
                            $fail('A hora de fim não pode ser após 18:00.');
                        }
                        if ($value <= $start_hour) {
                            $fail('A hora de fim deve ser posterior à hora de início.');
                        }
                    },
                ],
                "data_inicio" => "required|date|after_or_equal:{$today}",
                "data_fim" => "required|date|after_or_equal:{$tomorrow}|after:data_inicio",
                "sede_id" => "required|exists:sedes,id",
                "submodulo_id" => "required|exists:submodulos,id",
                "user_id" => "required|exists:users,id",
            ], [
                'data_inicio.after_or_equal' => 'A data de início deve ser a data atual ou posterior.',
                'data_fim.after_or_equal' => 'A data de fim deve ser posterior à data atual.',
                'data_fim.after' => 'A data de fim deve ser posterior à data de início.',
                'horario_inicio.date_format' => 'O formato da hora de início deve ser HH:MM.',
                'horario_fim.date_format' => 'O formato da hora de fim deve ser HH:MM.',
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
            $today = Carbon::today()->toDateString();
            $tomorrow = Carbon::tomorrow()->toDateString();
            $validated = $request->validate([
                "nome" => "required|string|max:25",
                "capacidade" => "required|integer",
                'status' => 'required|string|in:ativo,inativo',
                "horario_inicio" => [
                    "required",
                    "date_format:H:i",
                    function ($attribute, $value, $fail) {
                        $hour = (int) substr($value, 0, 2);
                        if ($hour < 7 || $hour > 18) {
                            $fail('A hora de início deve estar entre 07:00 até 18:00.');
                        }
                    },
                ],
                "horario_fim" => [
                    "required",
                    "date_format:H:i",
                    function ($attribute, $value, $fail) use ($request) {
                        $hour = (int) substr($value, 0, 2);
                        $start_hour = $request->input('horario_inicio');
                        if ($hour > 18 || ($hour == 18 && substr($value, 3, 2) != '00')) {
                            $fail('A hora de fim não pode ser após 18:00.');
                        }
                        if ($value <= $start_hour) {
                            $fail('A hora de fim deve ser posterior à hora de início.');
                        }
                    },
                ],
                "data_inicio" => "required|date|after_or_equal:{$today}",
                "data_fim" => "required|date|after_or_equal:{$tomorrow}|after:data_inicio",
                "sede_id" => "required|exists:sedes,id",
                "submodulo_id" => "required|exists:submodulos,id",
                "user_id" => "required|exists:users,id",
            ], [
                'data_inicio.after_or_equal' => 'A data de início deve ser a data atual ou posterior.',
                'data_fim.after_or_equal' => 'A data de fim deve ser posterior à data atual.',
                'data_fim.after' => 'A data de fim deve ser posterior à data de início.',
                'horario_inicio.date_format' => 'O formato da hora de início deve ser HH:MM.',
                'horario_fim.date_format' => 'O formato da hora de fim deve ser HH:MM.',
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
