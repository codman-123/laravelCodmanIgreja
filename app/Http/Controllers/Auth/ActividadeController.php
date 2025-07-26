<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActividadeRequest;
use App\Http\Requests\ActividadeUpdateRequest;
use App\Models\Actividade;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActividadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();;
        $isNotAdmin =  $user->nivel_acesso_id != 1 ? true : false;
        if ($isNotAdmin) {
            $actividades = Actividade::where('sede_id', $user->sede_id)->get();
            $sedes = Sede::where('id', $user->sede_id)->get();
        } else {
            $actividades = Actividade::all();
            $sedes = Sede::all();
        }
        return view('admin.menu.actividades.actividades',compact('sedes','actividades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->nivel_acesso_id == 2 && $request->sede_id != $user->sede_id) {
            return redirect()->back()->withErrors(['sede_id' => 'Você só pode criar atividades para sua própria sede.'])->withInput();
        }
        $atividade = Actividade::create($request->all());

        // Notificar TODOS os usuários para teste
        $usuarios = \App\Models\User::all();
        foreach ($usuarios as $usuario) {
            \App\Models\Notificacao::create([
                'user_id' => $usuario->id,
                'titulo' => 'Nova Atividade',
                'mensagem' => "Nova atividade '{$atividade->nome}' programada para " . \Carbon\Carbon::parse($atividade->data_inicio)->format('d/m/Y H:i'),
                'tipo' => 'info',
                'icone' => 'fas fa-calendar',
                'lida' => false,
                'link' => route('aluno.actividades'),
                'dados_extras' => [
                    'actividade_id' => $atividade->id,
                    'data_inicio' => $atividade->data_inicio,
                    'local' => $atividade->local
                ]
            ]);
        }
        return redirect()->route('admin.menu.actividade.index')->with('success', 'Atividade foi criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $actvidade = Actividade::find($id);
        return response()->json([
            "actividade" => $actvidade,
        ],200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
        $actvidade = Actividade::find($id);
        return response()->json(
            [
                "actividade" => $actvidade,
            ],200
        );
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $actvidade = Actividade::find($id);
        $actvidade->update($request->all());
        return redirect()->route('admin.menu.actividade.index')->with('success', 'Atividade foi atualizada com sucesso!');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $atividade = Actividade::find($id);
            if ($atividade) {
                $atividade->delete();
                return redirect()->route('admin.menu.actividade.index')->with('success', 'Atividade foi deletada com sucesso!');
            }
            return redirect()->route('admin.menu.actividade.index')->with('error', 'Atividade não encontrada!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao excluir a atividade: ' . $e->getMessage());
        }
    }
}
