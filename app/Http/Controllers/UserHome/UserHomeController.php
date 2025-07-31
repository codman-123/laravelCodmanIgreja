<?php

namespace App\Http\Controllers\UserHome;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curso;
use App\Models\Actividade;
use App\Models\User;

class UserHomeController extends Controller
{
    public function inicio(){
        return view('users.paginaPricipal.inicio');
    }

    public function actividades(){
        $actividades=Actividade::all();
        return view('users.paginaPricipal.actividades',compact('actividades'));
    }

    public function cursos(){
        $cursos=Curso::all();
        return view('users.paginaPricipal.cursos',compact('cursos'));
    }

    public function detalhesactivides($id){
        $actividade = Actividade::findOrFail($id);
        return view('users.paginaPricipal.detalhesactivides',compact('actividade'));
    }

    public function detalhesCursos($id)
    {
        $curso = Curso::with(['modulos.submodulos', 'turmas'])->findOrFail($id);
        return view('users.paginaPricipal.detalhesCursos', compact('curso'));
            
    }


    public function sobreAcerca(){
        $users = User::whereIn('nivel_acesso_id', [1, 2])
        ->whereHas('municipio.provincia', function ($query) {
            $query->where('id', 13);
        })
        ->with(['nivel_acesso', 'municipio.provincia', 'sede']) // <-- Correto
        ->get();



        $cursos=Curso::all();
        return view('users.paginaPricipal.sobreAcerca',compact('cursos','users'));
    }

    public function perfil(){
        return view('users.perfil');
    }

    
}
