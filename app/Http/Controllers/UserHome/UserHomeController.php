<?php

namespace App\Http\Controllers\UserHome;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserHomeController extends Controller
{
    public function inicio(){
        return view('users.paginaPricipal.inicio');
    }

    public function actividades(){
        return view('users.paginaPricipal.actividades');
    }

    public function cursos(){
        return view('users.paginaPricipal.cursos');
    }

    public function detalhesactivides(){
        return view('users.paginaPricipal.detalhesactivides');
    }

    public function detalhesCursos(){
        return view('users.paginaPricipal.detalhesCursos');
    }

    public function sobreAcerca(){
        return view('users.paginaPricipal.sobreAcerca');
    }

    public function perfil(){
        return view('users.perfil');
    }

    
}
