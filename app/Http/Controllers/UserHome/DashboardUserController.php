<?php

namespace App\Http\Controllers\UserHome;

use App\Http\Controllers\Controller;
use App\Models\Actividade;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardUserController extends Controller
{
    public function DashUserInicio(){
        return view('users.perfil.index');
    }

    public function DashUserActividades(){
        return view('users.perfil.actividades');
    }

    Public function DashUserCursos(){
        $cursos = Curso::with(["modulos","submodulos","modulos"])->whereSedeId(Auth::user()->sede_id)->whereStatus(1)->get();
        return view('users.perfil.curso',compact('cursos'));
    }

    public function DashUserDetalhesCurso(string $id){
        $curso = Curso::find($id); 
        return view('users.perfil.detalhesCursos',compact('curso'));  
    }

    public function DashUserdetalhes(){
        return view('users.perfil.detalhes');
    }

    public function detalhesActidades(){
        
        $actividades = Actividade::whereSedeId(Auth::user()->sede_id)->whereStatus(1)->paginate(5);
        return view('users.perfil.detalhesActidades',compact('actividades'));
    }

    public function etitarPerfil(){
        return view('users.perfil.etitarPerfil');
    }

    public function DashUserCertificados(){
        return view('users.perfil.certificados');
    }

    
}
