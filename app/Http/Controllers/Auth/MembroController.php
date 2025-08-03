<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Actividade;
use App\Models\Sede;
use App\Models\Solicitacao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembroController extends Controller
{
    public function index(){
         $actividades = Actividade::where('sede_id', Auth::user()->id)
            ->orderBy('data_inicio', 'desc')
            ->limit(5)
            ->get();
        return view('users.membro.dashboard',compact('actividades'));
    }

    public function grupos(){
        $users = User::all();
        return view('users.membro.grupos',compact('users'));
    }
    public function departamentos(){
        $users = User::all();
        return view('users.membro.departamentos',compact('users'));
    }

    public function solicitacoes(string $type){
        $users = User::whereNivelAcessoId('1')->orWhere("nivel_acesso_id","=",'2')->get();
        if(Auth::user()->nivel_acesso_id == 1 || Auth::user()->nivel_acesso_id == 2){
           $users = User::whereNivelAcessoId('3')->orWhere("nivel_acesso_id","=",'5')
           ->orWhere("nivel_acesso_id","=",'4')->get(); 
        }
        
        $sedes = Sede::all();
        return view('users.membro.solicitacoes',compact('users',"sedes"));
    }

    public function update(Request $request,string $id){
        $solicitacao = Solicitacao::find($id);
        $solicitacao->update($request->all());
        return back();
    }

    public function store(Request $request){
        Solicitacao::create($request->all());
        return back();
    }

}
