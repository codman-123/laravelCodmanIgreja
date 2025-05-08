<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActividadeRequest;
use App\Http\Requests\ActividadeUpdateRequest;
use App\Models\Actividade;
use App\Models\Sede;
use Illuminate\Http\Request;

class ActividadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actividades = Actividade::all();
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
        
        Actividade::create($request->all());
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
