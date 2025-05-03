<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AvaliacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $avaliacoes = Avaliacao::all();
        $disciplinas = \App\Models\Disciplina::all();
        $alunos = \App\Models\Aluno::all();
        $professores = \App\Models\User::all();
        return view('admin.menu.avaliacoes.index', compact('avaliacoes', 'disciplinas', 'alunos', 'professores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $disciplinas = \App\Models\Disciplina::all();
        $alunos = \App\Models\Aluno::all();
        $professores = \App\Models\User::all();

        return view('admin.menu.avaliacoes.create.index', compact('disciplinas', 'alunos', 'professores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nota' => 'required|numeric|between:0,10',
            'descricao' => 'nullable|string|max:255',
            'tipo_de_avaliacao' => 'required|string|max:100',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'aluno_id' => 'required|exists:alunos,id',
            'professor_id' => 'required|exists:professores,id',
            'data' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Avaliacao::create($request->all());
        return redirect()->route('admin.menu.avaliacoes.index')->with('success', 'Avaliação criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $avaliacao = Avaliacao::with(['disciplina', 'aluno', 'professor'])->find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacoes.index')->with('error', 'Avaliação não encontrada.');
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

        return view('admin.menu.avaliacoes.edit.index', compact('avaliacao'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $avaliacao = Avaliacao::find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacao.index')->with('error', 'Avaliação não encontrada.');
        }

        $validator = Validator::make($request->all(), [
            'nota' => 'numeric|between:0,10',
            'descricao' => 'nullable|string|max:255',
            'tipo_de_avaliacao' => 'string|max:100',
            'disciplina_id' => 'exists:disciplinas,id',
            'aluno_id' => 'exists:alunos,id',
            'professor_id' => 'exists:professores,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $avaliacao->update($request->all());
        return redirect()->route('admin.menu.avaliacoes.index')->with('success', 'Avaliação atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $avaliacao = Avaliacao::find($id);

        if (!$avaliacao) {
            return redirect()->route('admin.menu.avaliacoes.index')->with('error', 'Avaliação não encontrada.');
        }

        $avaliacao->delete();
        return redirect()->route('admin.menu.avaliacoes.index')->with('success', 'Avaliação deletada com sucesso.');
    }
}
