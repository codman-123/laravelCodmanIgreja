<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modulo\ModuloRequestCreate;
use App\Http\Requests\Modulo\ModuloRequestUpdate;
use App\Models\Curso;
use App\Models\Modulo;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $isSecretario = $user && $user->nivel_acesso_id == 2;
        if ($isSecretario) {
            $modulos = Modulo::where('sede_id', $user->sede_id)->get();
            $cursos = Curso::where('sede_id', $user->sede_id)->get();
            $sedes = Sede::where('id', $user->sede_id)->get();
        } else {
            $modulos = Modulo::all();
            $cursos = Curso::all();
            $sedes = Sede::all();
        }
        return view('admin.menu.academico.modulo',compact('cursos','sedes','modulos'));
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
    public function store(ModuloRequestCreate $request)
    {
        Modulo::create($request->all());
        session()->flash("modulo.store","value");
        return to_route('admin.menu.modulo.index');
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
    public function update(ModuloRequestUpdate $request, string $id)
    {
        $modulo = Modulo::find($id);
        $modulo->update($request->all());
        session()->flash("modulo.update","value");
       
        return to_route('admin.menu.modulo.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Modulo::destroy($id);
        session()->flash("modulo.destroy","value");
       
        return to_route('admin.menu.modulo.index');
    }
}
