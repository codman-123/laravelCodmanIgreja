<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frequencia;
use App\Models\Turma;
use App\Models\User;
use App\Models\Sede;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;

class FrequenciaController extends Controller
{
    public function index(Request $request)
    {
        $frequencias = Frequencia::with(['user', 'turma', 'sede'])->get();
        $turmas = Turma::where('status', 'ativo')->get();
        $sedes = Sede::all();
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo')->get();

        return view('admin.menu.frequencia.frequencia', compact('frequencias', 'turmas', 'sedes', 'alunos'));
    }

    public function create()
    {
        $turmas = Turma::where('status', 'ativo')->get();
        $sedes = Sede::all();
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo')->get();
        return view('admin.menu.frequencia.create', compact('turmas', 'sedes', 'alunos'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'turma_id' => 'required|exists:turmas,id',
                'user_id' => 'required|exists:users,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'observacoes' => 'nullable|string|max:255',
                'status' => 'required|string|in:Presente,Ausente',
            ]);

            // Verificar se o aluno está matriculado na turma
            $matricula = Matricula::where('user_id', $validated['user_id'])
                ->where('turma_id', $validated['turma_id'])
                ->where('status', 'ativo')
                ->first();

            if (!$matricula) {
                return Redirect::back()->withErrors(['error' => 'O aluno não está matriculado nesta turma.'])->withInput();
            }

            Frequencia::create($validated);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência criada com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro ao criar frequência: " . $e->getMessage());
            return Redirect::back()->withErrors(['error' => 'Erro ao criar a frequência: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Frequencia $frequencia)
    {
        return view('admin.menu.frequencia.show', compact('frequencia'));
    }

    public function edit(Frequencia $frequencia)
    {
        $turmas = Turma::where('status', 'ativo')->get();
        $sedes = Sede::all();
        $alunos = User::whereHas('nivel_acesso', function ($query) {
            $query->where('nome', 'aluno');
        })->where('status', 'ativo')->get();
        return view('components.frequencia.atualizar_frequencia', compact('frequencia', 'turmas', 'sedes', 'alunos'));
    }

    public function update(Request $request, Frequencia $frequencia)
    {
        try {
            $validated = $request->validate([
                'turma_id' => 'required|exists:turmas,id',
                'user_id' => 'required|exists:users,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'observacoes' => 'nullable|string|max:255',
                'status' => 'required|string|in:Presente,Ausente',
            ]);

            // Verificar se o aluno está matriculado na turma
            $matricula = Matricula::where('user_id', $validated['user_id'])
                ->where('turma_id', $validated['turma_id'])
                ->where('status', 'ativo')
                ->first();

            if (!$matricula) {
                return Redirect::back()->withErrors(['error' => 'O aluno não está matriculado nesta turma.'])->withInput();
            }

            $frequencia->update($validated);

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar frequência: " . $e->getMessage());
            return Redirect::back()->withErrors(['error' => 'Erro ao atualizar a frequência: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Frequencia $frequencia)
    {
        try {
            $frequencia->delete();
            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Frequência excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir frequência: " . $e->getMessage());
            return Redirect::back()->withErrors(['error' => 'Erro ao excluir a frequência: ' . $e->getMessage()]);
        }
    }

    public function getAlunosPorTurma($turma_id)
    {
        try {
            $turma = Turma::findOrFail($turma_id);

            $alunos = User::whereHas('nivel_acesso', function ($query) {
                $query->where('nome', 'aluno');
            })
            ->whereHas('matricula', function ($query) use ($turma_id) {
                $query->where('turma_id', $turma_id)->where('status', 'ativo');
            })
            ->where('status', 'ativo')
            ->select(['id', 'name', 'sobrenome'])
            ->get();

            Log::info("Alunos encontrados para turma {$turma_id}: " . $alunos->count());
            return response()->json($alunos);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning("Turma não encontrada: {$turma_id}");
            return response()->json(['error' => 'Turma não encontrada'], 404);
        } catch (\Exception $e) {
            Log::error("Erro ao buscar alunos para turma {$turma_id}: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao carregar alunos'], 500);
        }
    }

    public function storeMultiple(Request $request)
    {
        try {
            $validated = $request->validate([
                'turma_id' => 'required|exists:turmas,id',
                'sede_id' => 'required|exists:sedes,id',
                'data' => 'required|date|in:' . now()->format('Y-m-d'),
                'hora_entrada' => 'required|date_format:H:i',
                'hora_saida' => 'required|date_format:H:i',
                'alunos' => 'required|array',
                'alunos.*.selected' => 'nullable|boolean',
                'alunos.*.status' => 'required|string|in:Presente,Ausente',
            ]);

            // Verificar se os alunos selecionados estão matriculados na turma
            $alunoIds = array_keys($request->alunos);
            $matriculasValidas = Matricula::where('turma_id', $validated['turma_id'])
                ->whereIn('user_id', $alunoIds)
                ->where('status', 'ativo')
                ->pluck('user_id')
                ->toArray();

            foreach ($request->alunos as $user_id => $data) {
                if (isset($data['selected']) && $data['selected'] && in_array($user_id, $matriculasValidas)) {
                    Frequencia::create([
                        'turma_id' => $validated['turma_id'],
                        'user_id' => $user_id,
                        'sede_id' => $validated['sede_id'],
                        'data' => $validated['data'],
                        'hora_entrada' => $validated['hora_entrada'],
                        'hora_saida' => $validated['hora_saida'],
                        'status' => $data['status'],
                        'observacoes' => null,
                    ]);
                }
            }

            return Redirect::route('admin.menu.frequencia.index')->with('success', 'Presenças marcadas com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro ao marcar presenças: " . $e->getMessage());
            return Redirect::back()->withErrors(['error' => 'Erro ao marcar presenças: ' . $e->getMessage()])->withInput();
        }
    }
}
