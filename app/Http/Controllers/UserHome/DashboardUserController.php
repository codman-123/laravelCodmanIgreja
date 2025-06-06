<?php

namespace App\Http\Controllers\UserHome;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardUserController extends Controller
{
    public function DashUserInicio(){
        return view('users.perfil.index');
    }

    public function DashUserActividades(){
        return view('users.perfil.actividades');
    }

    Public function DashUserCursos(){
        return view('users.perfil.curso');
    }

    public function DashUserDetalhesCurso(){
        return view('users.perfil.detalhesCursos');  
    }

    public function DashUserdetalhes(){
        return view('users.perfil.detalhes');
    }

    public function detalhesActidades(){
        return view('users.perfil.detalhesActidades');
    }

    public function etitarPerfil(){
        return view('users.perfil.etitarPerfil');
    }

    public function DashUserCertificados(){
        return view('users.perfil.certificados');
    }

    
}
