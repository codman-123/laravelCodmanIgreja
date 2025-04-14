<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActividadeRequest;
use App\Models\Actividade;
use Illuminate\Http\Request;

class ActividadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actvidades = Actividade::all();
        return response()->json([
            "actividades" => $actvidades,
        ],200);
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
        
        $actvidade = Actividade::create($request->all());
        return response()->json([
            "actividade" => $actvidade,
        ],200);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ActividadeRequest $request, string $id)
    {
        
        $actvidade = Actividade::find($id);
        $actvidade->update($request->all());
        return response()->json([
            "actividade" => $actvidade,
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $actvidade = Actividade::destroy($id);
        return response()->json([
            "actividade" => $actvidade,
        ],200);
    }
}
