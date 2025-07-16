<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CursoRequest;
use App\Http\Requests\CursoRequestUpdate;
use App\Models\Curso;
use App\Models\Sede;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $isSecretario = $user && $user->nivel_acesso_id == 2;
        if ($isSecretario) {
            $cursos = Curso::where('sede_id', $user->sede_id)->get();
        } else {
            $cursos = Curso::all();
        }
        $sedes = Sede::all();
        if($auth_user->nivel_acesso_id == 1){
            $cursos = Curso::all();
        }
        $cursos = Curso::whereSedeId($auth_user->sede_id)->get();
        return view('admin.menu.academico.curso',compact('cursos','sedes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CursoRequest $request)
    {
        $user = auth()->user();
        if ($user->nivel_acesso_id == 2 && $request->sede_id != $user->sede_id) {
            return redirect()->back()->withErrors(['sede_id' => 'Você só pode criar cursos para sua própria sede.'])->withInput();
        }
        
        $requestAll = $request->all();
        $path = $request->capa->store('cursos/capas','public'); 
        $requestAll["capa"] = $path;
        if(Auth::user()->nivel_acesso_id !== 1){
            $requestAll["sede_id"] = Auth::user()->sede_id;
        }
        Curso::create($requestAll);
        session()->flash("curso.store","value");
        return to_route('admin.menu.curso.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $curso = Curso::find($id);
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $curso = Curso::find($id);
        return response()->json([
            "curso" => $curso,
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CursoRequestUpdate $request, string $id)
    {
        $curso = Curso::find($id);
        $user = auth()->user();
        
        if ($user->nivel_acesso_id == 2 && $curso->sede_id != $user->sede_id) {
            return redirect()->back()->withErrors(['sede_id' => 'Você só pode editar cursos da sua própria sede.'])->withInput();
        }
        
        if ($user->nivel_acesso_id == 2 && $request->sede_id != $user->sede_id) {
            return redirect()->back()->withErrors(['sede_id' => 'Você só pode editar cursos para sua própria sede.'])->withInput();
        }
        
        $requestAll = $request->all();
        if($request->has('capa') && $request->capa != null && !empty($request->capa)){
            Storage::disk('public')->delete($curso->capa);
            $path = $request->capa->store('cursos/capas/','public'); 
            $requestAll["capa"] = $path;
        }
        $data = array_filter($requestAll, fn($value) => $value !== null && $value !== '');
        $curso->update($data);
        session()->flash("curso.update","value");
       
        return to_route('admin.menu.curso.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $curso = Curso::find($id);
        $user = auth()->user();
        
        if ($user->nivel_acesso_id == 2 && $curso->sede_id != $user->sede_id) {
            return redirect()->back()->withErrors(['sede_id' => 'Você só pode excluir cursos da sua própria sede.']);
        }
        
        Curso::destroy($id);
        session()->flash("curso.destroy","value");
       
        return to_route('admin.menu.curso.index');
    }
}
