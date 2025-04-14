<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SedeRequest;
use App\Models\Sede;
use Illuminate\Http\Request;

class SedeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sedes = Sede::all();
        return response()->json([
            "sedes" => $sedes,
        ],200);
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
    public function store(SedeRequest $request)
    {
        
        $sede = Sede::create($request->all());
        return response()->json([
            "sede" => $sede,
        ],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sede = Sede::find($id);
        return response()->json([
            "sede" => $sede,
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
    public function update(SedeRequest $request, string $id)
    {
        
        $sede = Sede::find($id);
        $sede->update($request->all());
        return response()->json([
            "sede" => $sede,
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sede = Sede::destroy($id);
        return response()->json([
            "sede" => $sede,
        ],200);
    }
}
