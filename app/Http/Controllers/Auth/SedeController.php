<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SedeRequest;
use App\Http\Requests\SedeUpdateRequest;
use App\Models\Provincia;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SedeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sedes = Sede::all();
        $provincias = Provincia::all();

        return view('admin.menu.sede.sede',compact('sedes','provincias'));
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
        session()->flash('sede.store',"value");
        
        return to_route('admin.menu.sede.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sede = Sede::find($id);
        
        $provincias = Provincia::all();
        return view('admin.menu.sede.show',compact('sede','provincias'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sede = Sede::find($id);
        return response()->json(
            [
                "sede" => $sede,
            ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SedeUpdateRequest $request, string $id)
    {
        $sede = Sede::find($id);
        $sede->update($request->all());
        session()->flash('sede.update',"value");
        if(Auth::user()->nivel_acesso_id == 2 ){
            return to_route('admin.menu.sede.show',[$id]);
        }
        return to_route('admin.menu.sede.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sede = Sede::destroy($id);
        
        session()->flash('sede.destroy',"value");
        
        return to_route('admin.menu.sede.index');
    }
}
