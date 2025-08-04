<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sede;
use App\Models\User;
use App\Models\Actividade;
use App\Models\Frequencia_actividade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Turma;
use Mpdf\Mpdf;
use App\Models\Matricula;

class FrequenciaActividadeController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        if ($authUser->nivel_acesso_id == 3) {
            return redirect()->route('admin.menu.index')->with('error', 'Professores não podem acessar a marcação de presença em atividades.');
        }
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $sedes = $isSecretario ? Sede::where('id', $authUser->sede_id)->get() : Sede::all();
        $actividades = $isSecretario ? Actividade::whereSedeId($authUser->sede_id)->get() : Actividade::all();
        $turmas = $isSecretario ? Turma::where('sede_id', $authUser->sede_id)->get() : Turma::all();
        return view('admin.menu.frequencia.frequencia_actividade', compact('sedes', 'actividades', 'turmas'));
    }

    // AJAX: retorna alunos, professores e membros da sede
    public function getUsuariosPorSede(Request $request)
    {
        $authUser = Auth::user();
        if ($authUser->nivel_acesso_id == 2) { // Secretário
            $sede_id = $authUser->sede_id;
        } else {
            $sede_id = $request->input('sede_id');
        }

        $atividade_id = $request->input('actividade_id');
        $presencas = collect();
        if ($atividade_id) {
            $presencas = \App\Models\Frequencia_actividade::where('actividade_id', $atividade_id)
                ->pluck('user_id')->toArray();
        }

        $alunos = User::where('nivel_acesso_id', 4)
            ->where('sede_id', $sede_id)
            ->get(['id', 'name', 'sobrenome'])
            ->map(function($aluno) use ($presencas) {
                $aluno->tem_presenca = in_array($aluno->id, $presencas);
                return $aluno;
            });

        $professores = User::where('nivel_acesso_id', 3)
            ->where('sede_id', $sede_id)
            ->get(['id', 'name', 'sobrenome'])
            ->map(function($prof) use ($presencas) {
                $prof->tem_presenca = in_array($prof->id, $presencas);
                return $prof;
            });

        $membros = User::where('nivel_acesso_id', 5)
            ->where('sede_id', $sede_id)
            ->get(['id', 'name', 'sobrenome'])
            ->map(function($membro) use ($presencas) {
                $membro->tem_presenca = in_array($membro->id, $presencas);
                return $membro;
            });

        return response()->json([
            'alunos' => $alunos,
            'professores' => $professores,
            'membros' => $membros
        ]);
    }

    public function getDadosActividade($id)
    {
        $atividade = Actividade::find($id);
        if (!$atividade) {
            return response()->json(['error' => 'Atividade não encontrada'], 404);
        }
        return response()->json([
            'data_inicio' => $atividade->data_inicio,
            'data_fim' => $atividade->data_fim,
            'horario_inicio' => $atividade->horario_inicio,
            'horario_fim' => $atividade->horario_fim,
        ]);
    }

    // Registra presenças de alunos, professores e membros em atividades
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $isAdmin = $authUser->nivel_acesso_id == 1;
        if (!$isSecretario && !$isAdmin) {
            if ($request->ajax()) return response()->json(['error' => 'Apenas administradores e secretários podem registrar frequência de atividades.'], 403);
            return Redirect::back()->withErrors(['error' => 'Apenas administradores e secretários podem registrar frequência de atividades.']);
        }

        $validated = $request->validate([
            'sede_id' => 'required|exists:sedes,id',
            'actividade_id' => 'required|exists:actividades,id',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fim' => 'nullable|date_format:H:i',
            'observacoes' => 'nullable|string',
            'alunos' => 'nullable|array',
            'professores' => 'nullable|array',
            'membros' => 'nullable|array',
        ]);

        $ids = [];
        if ($request->has('alunos')) {
            foreach ($request->alunos as $aluno_id) {
                $status = $request->input('status_aluno')[$aluno_id] ?? 'Presente';
                $freq = Frequencia_actividade::create([
                    'user_id' => $aluno_id,
                    'sede_id' => $validated['sede_id'],
                    'actividade_id' => $validated['actividade_id'],
                    'hora_inicio' => $validated['hora_inicio'] ?? null,
                    'hora_fim' => $validated['hora_fim'] ?? null,
                    'data_inicio' => $validated['data_inicio'],
                    'data_fim' => $validated['data_fim'] ?? null,
                    'status' => $status,
                    'observacoes' => $validated['observacoes'] ?? null,
                    'dia_semana' => \Carbon\Carbon::parse($validated['data_inicio'])->locale('pt_BR')->dayName,
                ]);
                $ids[] = $freq->id;
            }
        }
        if ($request->has('professores')) {
            foreach ($request->professores as $prof_id) {
                $status = $request->input('status_prof')[$prof_id] ?? 'Presente';
                $freq = Frequencia_actividade::create([
                    'user_id' => $prof_id,
                    'sede_id' => $validated['sede_id'],
                    'actividade_id' => $validated['actividade_id'],
                    'hora_inicio' => $validated['hora_inicio'] ?? null,
                    'hora_fim' => $validated['hora_fim'] ?? null,
                    'data_inicio' => $validated['data_inicio'],
                    'data_fim' => $validated['data_fim'] ?? null,
                    'status' => $status,
                    'observacoes' => $validated['observacoes'] ?? null,
                    'dia_semana' => \Carbon\Carbon::parse($validated['data_inicio'])->locale('pt_BR')->dayName,
                ]);
                $ids[] = $freq->id;
            }
        }
        if ($request->has('membros')) {
            foreach ($request->membros as $membro_id) {
                $status = $request->input('status_membro')[$membro_id] ?? 'Presente';
                $freq = Frequencia_actividade::create([
                    'user_id' => $membro_id,
                    'sede_id' => $validated['sede_id'],
                    'actividade_id' => $validated['actividade_id'],
                    'hora_inicio' => $validated['hora_inicio'] ?? null,
                    'hora_fim' => $validated['hora_fim'] ?? null,
                    'data_inicio' => $validated['data_inicio'],
                    'data_fim' => $validated['data_fim'] ?? null,
                    'status' => $status,
                    'observacoes' => $validated['observacoes'] ?? null,
                    'dia_semana' => \Carbon\Carbon::parse($validated['data_inicio'])->locale('pt_BR')->dayName,
                ]);
                $ids[] = $freq->id;
            }
        }
        if (empty($ids)) {
            if ($request->ajax()) return response()->json(['error' => 'Selecione pelo menos um aluno, professor ou membro para registrar presença.'], 422);
            return Redirect::back()->withErrors(['error' => 'Selecione pelo menos um aluno, professor ou membro para registrar presença.']);
        }
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Presença de atividade marcada com sucesso!']);
        return Redirect::back()->with('success', 'Presença de atividade marcada com sucesso!');
    }

    public function gerarRelatorioPresencaAtividade($actividade_id)
    {
        $atividade = Actividade::findOrFail($actividade_id);
        $presencas = Frequencia_actividade::where('actividade_id', $actividade_id)
            ->with('user')
            ->where('status', 'Presente')
            ->get();
        $alunos = $presencas->filter(fn($p) => $p->user && $p->user->nivel_acesso_id == 4);
        $professores = $presencas->filter(fn($p) => $p->user && $p->user->nivel_acesso_id == 3);
        $membros = $presencas->filter(fn($p) => $p->user && $p->user->nivel_acesso_id == 5);
        $dataRelatorio = now()->format('d/m/Y H:i:s');
        $view = view('admin.menu.frequencia.relatorio_atividade_pdf', compact('atividade', 'alunos', 'professores', 'membros', 'dataRelatorio'))->render();
        $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
        $mpdf->WriteHTML($view);
        $nomeArquivo = 'relatorio_presenca_atividade_' . $atividade->id . '_' . now()->format('Ymd_His') . '.pdf';
        return response($mpdf->Output($nomeArquivo, 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $nomeArquivo . '"');
    }
}