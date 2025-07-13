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
        $auth_user = Auth::user();
        if($auth_user->nivel_acesso_id == 1){
            $actividades = Actividade::all();
        }
        $actividades = Actividade::whereSedeId($auth_user->sede_id)->get();
        $sedes = Sede::all();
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
    public function store(ActividadeRequest $request)
    {
        $auth_user = Auth::user();
        $requestAll = $request->all();
        if($auth_user->nivel_acesso_id !== 1){
            $requestAll["sede_id"] = $auth_user->sede_id;
        }
        Actividade::create($requestAll);
        session()->flash("actividade.store","value");
        return to_route('admin.menu.actividade.index');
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
    public function update(ActividadeUpdateRequest $request, string $id)
    {
        
        $actvidade = Actividade::find($id);
        $actvidade->update($request->all());
        session()->flash("actividade.update","value");
        
        return to_route('admin.menu.actividade.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Actividade::destroy($id);
        session()->flash("actividade.destroy","value");
        
        return to_route('admin.menu.actividade.index');
    }
}
