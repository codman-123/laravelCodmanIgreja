<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use App\Models\Nota;
use App\Models\Sede;
use App\Models\TipoAvaliacao;
use App\Models\Turma;
use App\Models\User; // Importando o modelo de usuário
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; // Adicionado para obter o usuário logado
use Illuminate\Support\Facades\Log;

class AvaliacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $avaliacoes = Avaliacao::with(['nota', 'tipoAvaliacao', 'aluno', 'professor', 'turma.submodulo.modulo'])->get();
        
        // Debug temporário
        if($avaliacoes->count() > 0) {
            $primeira = $avaliacoes->first();
            Log::info('Debug Avaliação:', [
                'id' => $primeira->id,
                'nota_id' => $primeira->nota_id,
                'nota_valor' => $primeira->nota ? $primeira->nota->valor : 'NULL',
                'turma_id' => $primeira->turma_id,
                'turma_nome' => $primeira->turma ? $primeira->turma->nome : 'NULL',
                'submodulo_nome' => $primeira->turma && $primeira->turma->submodulo ? $primeira->turma->submodulo->nome : 'NULL'
            ]);
        }
        
        $tiposAvaliacao = TipoAvaliacao::all(); // Obter tipos de avaliação
        $turmas = \App\Models\Turma::with(['submodulo.modulo'])->get();
        // Montar array de cursos a partir das turmas
        $cursos = $turmas->map(function($turma) {
            return $turma->submodulo && $turma->submodulo->modulo ? $turma->submodulo->modulo->curso_id : null;
        })->filter()->unique()->values();
        // Buscar os cursos completos
        $cursos = \App\Models\Curso::whereIn('id', $cursos)->get();
        if(Auth::user()->nivel_acesso_id === 3){
            $avaliacoes = Avaliacao::whereProfessorId(Auth::user()->id)->get();
            $turmas = Turma::whereUserId(Auth::user()->id)->get();
        }
        if(Auth::user()->nivel_acesso_id === 2){
            $avaliacoes = Avaliacao::whereSedeId(Auth::user()->sede_id)->get();
            $turmas = Turma::whereSedeId(Auth::user()->sede_id)->get();
        }
        return view('admin.menu.avaliacoes.index', compact('avaliacoes', 'tiposAvaliacao', 'turmas', 'cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiposAvaliacao = TipoAvaliacao::all(); // Obter tipos de avaliação
        $turmas = \App\Models\Turma::with(['submodulo.modulo'])->get();
        // Montar array de cursos a partir das turmas
        $cursos = $turmas->map(function($turma) {
            return $turma->submodulo && $turma->submodulo->modulo ? $turma->submodulo->modulo->curso_id : null;
        })->filter()->unique()->values();
        // Buscar os cursos completos
        $cursos = \App\Models\Curso::whereIn('id', $cursos)->get();
        $sedes = Sede::all();
        return view('admin.menu.avaliacoes.create.index', compact("sedes",'tiposAvaliacao', 'turmas', 'cursos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'data_avaliacao' => 'required|date',
            'tipo_avaliacao_id' => 'required|exists:tipo_avaliacoes,id',
            'turma_id' => 'required|exists:turmas,id',
            'notas' => 'required|array',
        ]);
        // Só pode avaliar na data de hoje
        if ($validated['data_avaliacao'] !== date('Y-m-d')) {
            return back()->with('error', 'Só é permitido avaliar na data de hoje!');
        }
        foreach ($validated['notas'] as $aluno_id => $nota) {
            // Impedir avaliação duplicada
            $existe = Avaliacao::where('user_id', $aluno_id)
                ->where('turma_id', $validated['turma_id'])
                ->where('tipo_avaliacao_id', $validated['tipo_avaliacao_id'])
                ->where('data_avaliacao', $validated['data_avaliacao'])
                ->exists();
            if ($existe) {
                continue; // Ou retorne erro, se preferir
            }
            Avaliacao::create([
                'user_id' => $aluno_id,
                'turma_id' => $validated['turma_id'],
                'tipo_avaliacao_id' => $validated['tipo_avaliacao_id'],
                'data_avaliacao' => $validated['data_avaliacao'],
                'nota' => $nota,
            ]);
        }
        return back()->with('success', 'Avaliação registrada com sucesso!');
    }

    /**
     * Avaliação em massa (igual frequência em massa)
     */
    public function storeMultiple(Request $request)
    {
        $authUser = Auth::user();
        $isSecretario = $authUser->nivel_acesso_id == 2;
        $authSedeId = $authUser->sede_id;
        $request->validate([
            'turma_id' => 'required|exists:turmas,id',
            'tipo_de_avaliacao' => 'required|exists:tipo_avaliacoes,id',
            'data' => 'required|date',
            'notas' => 'required|array|min:1',
            'notas.*' => 'nullable|numeric|min:0|max:20',
        ]);
        if ($request->data !== date('Y-m-d')) {
            return back()->with('error_alert', 'Só é permitido avaliar na data de hoje!')->withInput();
        }
        $turma = \App\Models\Turma::findOrFail($request->turma_id);
        if ($isSecretario && $turma->sede_id != $authSedeId) {
            return back()->with('error_alert', 'Você só pode avaliar turmas da sua sede.')->withInput();
        }
        $tipoAvaliacaoId = $request->tipo_de_avaliacao;
        $dataAvaliacao = $request->data;
        $descricao = $request->descricao ?? '';
        $count = 0;
        $alunosDuplicados = [];
        foreach ($request->notas as $aluno_id => $notaValor) {
            if ($notaValor === null || $notaValor === '') continue;
            $existe = \App\Models\Avaliacao::where('user_id', $aluno_id)
                ->where('turma_id', $turma->id)
                ->where('tipo_avaliacao_id', $tipoAvaliacaoId)
                ->where('data_avaliacao', $dataAvaliacao)
                ->exists();
            if ($existe) {
                $aluno = \App\Models\User::find($aluno_id);
                $alunosDuplicados[] = $aluno ? ($aluno->name . ' ' . $aluno->sobrenome) : 'ID ' . $aluno_id;
                continue;
            }
            $aluno = \App\Models\User::where('id', $aluno_id)
                ->where('nivel_acesso_id', 4)
                ->where('status', 'ativo')
                ->first();
            if (!$aluno) continue;
            $matricula = \App\Models\Matricula::where('user_id', $aluno_id)
                ->where('turma_id', $turma->id)
                ->where('status', 'ativo')
                ->first();
            if (!$matricula) continue;
            $nota = \App\Models\Nota::create(['valor' => $notaValor]);
            \App\Models\Avaliacao::create([
                'nota_id' => $nota->id,
                'descricao' => $descricao,
                'data_avaliacao' => $dataAvaliacao,
                'tipo_avaliacao_id' => $tipoAvaliacaoId,
                'status' => true,
                'sede_id' => $turma->sede_id,
                'user_id' => $aluno_id,
                'professor_id' => $authUser->id,
                'turma_id' => $turma->id,
                'curso_id' => $turma->submodulo && $turma->submodulo->modulo ? $turma->submodulo->modulo->curso_id : null,
            ]);
            $count++;
        }
        if (count($alunosDuplicados) > 0) {
            return back()->with('error_alert', 'Os seguintes alunos já foram avaliados neste tipo hoje: ' . implode(', ', $alunosDuplicados))->withInput();
        }
        if ($count > 0) {
            return redirect()->route('admin.menu.avaliacao.index')->with('success', "$count avaliações lançadas com sucesso!");
        } else {
            return back()->with('error_alert', 'Nenhuma avaliação foi criada. Verifique se os alunos estão matriculados na turma ou se já foram avaliados hoje.')->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $avaliacao = Avaliacao::with([
            'nota',
            'tipoAvaliacao',
            'aluno',
            'professor',
            'turma',
            'curso',
            'sede'
        ])->find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacao.index')->with('error', 'Avaliação não encontrada.');
        }

        return view('admin.menu.avaliacoes.show', compact('avaliacao'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $avaliacao = Avaliacao::find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacao.index')->with('error', 'Avaliação não encontrada.');
        }

        $tiposAvaliacao = TipoAvaliacao::all(); // Obter tipos de avaliação
        $turmas = \App\Models\Turma::with(['submodulo.modulo'])->get();
        // Montar array de cursos a partir das turmas
        $cursos = $turmas->map(function($turma) {
            return $turma->submodulo && $turma->submodulo->modulo ? $turma->submodulo->modulo->curso_id : null;
        })->filter()->unique()->values();
        $cursos = \App\Models\Curso::whereIn('id', $cursos)->get();
        return view('admin.menu.avaliacoes.edit.index', compact('avaliacao', 'tiposAvaliacao', 'turmas', 'cursos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $avaliacao = Avaliacao::find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacao.index')
                ->with('error_alert', ' Avaliação não encontrada.');
        }

        $professor = request()->user();
        // Validar se a turma pertence ao professor logado
        $turma = $professor->turmas()->where('turmas.id', $request->turma_id)->with(['submodulo.modulo'])->first();
        if (!$turma) {
            return redirect()->back()->withErrors(['turma_id' => 'Turma inválida para este professor.'])->withInput();
        }
        // Obter o curso da turma
        $curso_id = $turma->submodulo && $turma->submodulo->modulo ? $turma->submodulo->modulo->curso_id : null;
        if (!$curso_id) {
            return redirect()->back()->withErrors(['turma_id' => 'Não foi possível identificar o curso da turma selecionada.'])->withInput();
        }
        $validator = Validator::make($request->all(), [
            'nota' => 'numeric|between:0,10',
            'descricao' => 'nullable|string|max:255',
            'tipo_de_avaliacao' => 'exists:tipo_avaliacoes,id',
            'aluno_id' => [
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $user = User::find($value);
                        if (!$user || $user->nivel_acesso_id != 4) {
                            $fail('O usuário selecionado não é um aluno válido.');
                        }
                    }
                },
            ],
            'turma_id' => 'required|exists:turmas,id',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            Log::error('Erro de validação ao atualizar avaliação:', $errors);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error_alert', ' Erro de validação: ' . implode(', ', $errors));
        }

        try {
            // Atualizar a nota se houver alteração
            if ($request->has('nota')) {
                $avaliacao->nota->update(['valor' => $request->nota]);
            }
            // Atualizar avaliação, incluindo todos os campos do model
            $avaliacao->update(array_merge(
                $request->except('nota', 'aluno_id'),
                [
                    'user_id' => $request->aluno_id,
                    'professor_id' => $professor->id,
                    'sede_id' => $professor->sede_id,
                    'turma_id' => $request->turma_id,
                    'curso_id' => $curso_id
                ]
            ));

            Log::info('Avaliação atualizada com sucesso:', ['avaliacao_id' => $avaliacao->id]);
            return redirect()->route('admin.menu.avaliacao.index')->with('success', 'Avaliação foi atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar avaliação:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withErrors(['error' => 'Erro ao atualizar avaliação: ' . $e->getMessage()])
                ->withInput()
                ->with('error_alert', ' Erro ao atualizar avaliação: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $avaliacao = Avaliacao::find($id);

            if (!$avaliacao) {
                return redirect()->route('admin.menu.avaliacao.index')
                    ->with('error_alert', ' Avaliação não encontrada.');
            }

            // Primeiro deleta a avaliação
            $nota = $avaliacao->nota;
            $avaliacao->delete();
            // Depois deleta a nota, se existir
            if ($nota) {
                $nota->delete();
            }

            Log::info('Avaliação deletada com sucesso:', ['avaliacao_id' => $id]);
            return redirect()->route('admin.menu.avaliacao.index')->with('success_alert', 'Avaliação foi deletada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao deletar avaliação:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('admin.menu.avaliacao.index')
                ->with('error_alert', 'Erro ao deletar avaliação: ' . $e->getMessage());
        }
    }

    /**
     * Buscar alunos por turma
     */
    public function getAlunosPorTurma($turma_id)
    {
        try {
            $turma = \App\Models\Turma::find($turma_id);
            if (!$turma) {
                return response()->json(['error' => 'Turma não encontrada.'], 404);
            }

            $alunos = User::where('nivel_acesso_id', 4)
                ->whereHas('matriculas', function ($query) use ($turma_id) {
                    $query->where('turma_id', $turma_id)->where('status', 'ativo');
                })
                ->where('status', 'ativo')
                ->select(['id', 'name', 'sobrenome'])
                ->get();

            return response()->json(['alunos' => $alunos]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao carregar alunos'], 500);
        }
    }
}
