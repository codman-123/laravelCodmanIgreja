<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Turma;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsuarios = User::count();
        $totalTurmas = Turma::count();
        $totalProfessores = User::where('nivel_acesso_id', 3)->count();
        $totalEstudantes = User::where('nivel_acesso_id', 4)->count();

        return view('admin.index', compact(
            'totalUsuarios',
            'totalTurmas',
            'totalProfessores',
            'totalEstudantes'
        ));
    }
    
    public function show()
    {
        return view('admin.menu.show');
    }
    
    public function create()
    {
        return view('admin.menu.create');
    }
    
    public function edit($id)
    {
        return view('admin.menu.edit', compact('id'));
    }

    public function professor(){
        return view('professores.dashboard');
    }

    public function secretario(){
        return view('secretario.dashboard');
    }

}
