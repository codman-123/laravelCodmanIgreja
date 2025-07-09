<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CursoRequest;
use App\Http\Requests\CursoRequestUpdate;
use App\Models\Curso;
use App\Models\Sede;
use App\Models\Status;
use Illuminate\Http\Request;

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
        Curso::create($request->all());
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
        $curso->update($request->all());
        session()->flash("curso.update","value");
       
        return to_route('admin.menu.curso.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Curso::destroy($id);
        session()->flash("curso.destroy","value");
       
        return to_route('admin.menu.curso.index');
    }
}
