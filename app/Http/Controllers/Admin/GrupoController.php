<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Grupo\CreateGrupoRequest;
use App\Http\Requests\Grupo\UpdateGrupoRequest;
use App\Models\Grupo;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class GrupoController extends Controller
{
    public function index (){
        $grupos = Grupo::all();
        $users = User::doesntHave('grupos')->get();
        $sedes = Sede::all();
        if(Auth::user()->nivel_acesso_id == 2){
            $grupos = Grupo::whereSedeId(Auth::user()->sede_id)->get();
            $users = User::doesntHave('grupos')->whereSedeId(Auth::user()->sede_id)->get();
        }
        return view('admin.menu.grupo.grupo',compact('users',"grupos","sedes"));
    }

    public function store(CreateGrupoRequest $request){
        $group = Grupo::create($request->all());
        $group->membros()->syncWithoutDetaching([$request->user_id]);
        session()->flash("grupo.store","value");
        return to_route('admin.menu.grupo.index');
    }

    public function destroy($id){
        $grupo = Grupo::find($id);
        $grupo->delete();
        
        session()->flash("grupo.destroy","value");
        return to_route('admin.menu.grupo.index');
    }

    public function update(UpdateGrupoRequest $request,$id){
        $grupo = Grupo::find($id);
        $grupo->update($request->all());
        
        session()->flash("grupo.update","value");
        return to_route('admin.menu.grupo.index');
    }

    // info de um grupo
    public function show($id){
        $users = User::doesntHave('grupos')->get();
        $grupo= Grupo::with(["membros"])->find($id);
        return view('admin.menu.grupo.membros',compact('users',"grupo"));
    }


    public function adicionar_membro(Request $request){
        $grupo = Grupo::find($request->grupo_id);
        $grupo->membros()->syncWithoutDetaching([$request->user_id]);
        Session::put("store-membro","value");
        return to_route('admin.menu.grupo.show',[$request->grupo_id]);
        
    }

    public function remover_membro($grupo,Request $request){
        $grupo = Grupo::find($grupo);
        $grupo->membros()->detach([$request->user_id]);
        Session::put("destroy-membro","value");
        return to_route('admin.menu.grupo.show',[$grupo]);
    }
}
