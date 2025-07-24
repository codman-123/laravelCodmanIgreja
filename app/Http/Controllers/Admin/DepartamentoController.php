<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Departamento\CreateDepartamentooRequest;
use App\Http\Requests\Departamento\UpdateDepartamentooRequest;
use App\Models\Departamento;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DepartamentoController extends Controller
{
    public function index (){
        $departamentos = Departamento::all();
        $users = User::doesntHave('departamentos')->get();
        $sedes = Sede::all();
        if(Auth::user()->nivel_acesso_id == 2){
            $departamentos = Departamento::whereSedeId(Auth::user()->sede_id)->get();
            $users = User::doesntHave('grupos')->whereSedeId(Auth::user()->sede_id)->get();
        }
        return view('admin.menu.departamento.departamento',compact('users',"departamentos","sedes"));
    }

    public function store(CreateDepartamentooRequest $request){
        $dep = Departamento::create($request->all());
        $dep->membros()->syncWithoutDetaching([$request->user_id]);
        session()->flash("departamento.store","value");
        return to_route('admin.menu.departamento.index');
    }

    public function destroy($id){
        $departamento = Departamento::find($id);
        $departamento->delete();
        
        session()->flash("departamento.destroy","value");
        return to_route('admin.menu.departamento.index');
    }

    public function update(UpdateDepartamentooRequest $request,$id){
        $departamento = Departamento::find($id);
        $departamento->update($request->all());
        
        session()->flash("departamento.update","value");
        return to_route('admin.menu.departamento.index');
    }
    // info de um dep
    public function show($id){
        $users = User::doesntHave('departamentos')->get();
        $departamento = Departamento::with(["membros"])->find($id);
        return view('admin.menu.departamento.membros',compact('users',"departamento"));
    }


    public function adicionar_membro(Request $request){
        $dep = Departamento::find($request->departamento_id);
        $dep->membros()->syncWithoutDetaching([$request->user_id]);
        Session::put("store-membro","value");
        return to_route('admin.menu.departamento.show',[$request->departamento_id]);
        
    }

    public function remover_membro($grupo,Request $request){
        $dep = Departamento::find($grupo);
        $dep->membros()->detach([$request->user_id]);
        Session::put("destroy-membro","value");
        return to_route('admin.menu.departamento.show',[$grupo]);
    }
}
