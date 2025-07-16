<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Se for aluno, redirecionar para a dashboard específica do aluno
        if ($user->nivel_acesso_id == 4) {
            return redirect()->route('aluno.dashboard');
        }
        
        $isSecretario = $user->nivel_acesso_id == 2;
        if ($isSecretario) {
            $sedeId = $user->sede_id;
            $totalEstudantes = \App\Models\User::where('nivel_acesso_id', 4)->where('sede_id', $sedeId)->count();
            $totalProfessores = \App\Models\User::where('nivel_acesso_id', 3)->where('sede_id', $sedeId)->count();
            $totalTurmas = \App\Models\Turma::where('sede_id', $sedeId)->count();
            $totalCursos = \App\Models\Curso::where('sede_id', $sedeId)->count();

            // Novos alunos e formadores este mês
            $novosAlunosMes = \App\Models\User::where('nivel_acesso_id', 4)
                ->where('sede_id', $sedeId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            $novosFormadoresMes = \App\Models\User::where('nivel_acesso_id', 3)
                ->where('sede_id', $sedeId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Novos alunos e formadores na semana passada
            $startOfLastWeek = now()->subWeek()->startOfWeek();
            $endOfLastWeek = now()->subWeek()->endOfWeek();
            $novosAlunosSemana = \App\Models\User::where('nivel_acesso_id', 4)
                ->where('sede_id', $sedeId)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();
            $novosFormadoresSemana = \App\Models\User::where('nivel_acesso_id', 3)
                ->where('sede_id', $sedeId)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();

            // Dados para o gráfico: contagem mensal de alunos e formadores
            $alunosPorMes = [];
            $formadoresPorMes = [];
            for ($i = 1; $i <= 12; $i++) {
                $alunosPorMes[] = \App\Models\User::where('nivel_acesso_id', 4)
                    ->where('sede_id', $sedeId)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $formadoresPorMes[] = \App\Models\User::where('nivel_acesso_id', 3)
                    ->where('sede_id', $sedeId)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
            }
            return view('admin.index', compact(
                'totalCursos',
                'totalTurmas',
                'totalProfessores',
                'totalEstudantes',
                'alunosPorMes',
                'formadoresPorMes',
                'isSecretario',
                'novosAlunosMes',
                'novosFormadoresMes',
                'novosAlunosSemana',
                'novosFormadoresSemana'
            ));
        } else {
            $totalUsuarios = \App\Models\User::count();
            $totalTurmas = \App\Models\Turma::count();
            $totalProfessores = \App\Models\User::where('nivel_acesso_id', 3)->count();
            $totalEstudantes = \App\Models\User::where('nivel_acesso_id', 4)->count();
            // Dados para o gráfico: contagem mensal de alunos e formadores (todas as sedes)
            $alunosPorMes = [];
            $formadoresPorMes = [];
            for ($i = 1; $i <= 12; $i++) {
                $alunosPorMes[] = \App\Models\User::where('nivel_acesso_id', 4)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $formadoresPorMes[] = \App\Models\User::where('nivel_acesso_id', 3)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
            }
            return view('admin.index', compact(
                'totalUsuarios',
                'totalTurmas',
                'totalProfessores',
                'totalEstudantes',
                'alunosPorMes',
                'formadoresPorMes',
                'isSecretario'
            ));
        }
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
}
