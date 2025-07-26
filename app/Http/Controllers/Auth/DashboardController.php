<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Actividade;
use App\Models\Provincia;
use App\Models\User;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{


    public function getDataByMonth($tabela,$chosenSede=false)
    {
        $currentYear = now()->year;

        if($chosenSede){
            $dataByMonth = DB::table($tabela)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $currentYear)
            ->whereSedeId(Auth::user()->sede_id)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
        }
        $dataByMonth = DB::table($tabela)
        ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->whereYear('created_at', $currentYear)
        ->groupByRaw('MONTH(created_at)')
        ->get()
        ->pluck('total', 'month')
        ->toArray();

        $result = array_fill(1, 12, 0);

        foreach ($dataByMonth as $month => $total) {
            $result[$month] = $total;
        }
        $months = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ];

        $formattedResult = [];
        foreach ($result as $month => $total) {
            $formattedResult[] = [
                'month' => $months[$month],
                'total' => $total,
            ];
        }

        return $formattedResult;
    }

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
            $totalEstudantes = User::where('nivel_acesso_id', 4)->where('sede_id', $sedeId)->count();
            $totalProfessores = User::where('nivel_acesso_id', 3)->where('sede_id', $sedeId)->count();
            $totalTurmas = Turma::where('sede_id', $sedeId)->count();
            $totalCursos = \App\Models\Curso::where('sede_id', $sedeId)->count();

            // Novos alunos e formadores este mês
            $novosAlunosMes = User::where('nivel_acesso_id', 4)
                ->where('sede_id', $sedeId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            $novosFormadoresMes = User::where('nivel_acesso_id', 3)
                ->where('sede_id', $sedeId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            // Novos alunos e formadores na semana passada
            $startOfLastWeek = now()->subWeek()->startOfWeek();
            $endOfLastWeek = now()->subWeek()->endOfWeek();
            $novosAlunosSemana = User::where('nivel_acesso_id', 4)
                ->where('sede_id', $sedeId)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();
            $novosFormadoresSemana = User::where('nivel_acesso_id', 3)
                ->where('sede_id', $sedeId)
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();

            // Dados para os gráficos: contagem mensal de alunos, formadores e actividades
            $alunosPorMes = [];
            $formadoresPorMes = [];
            $actividadesPorMes = [];
            for ($i = 1; $i <= 12; $i++) {
                $alunosPorMes[] = User::where('nivel_acesso_id', 4)
                    ->where('sede_id', $sedeId)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $formadoresPorMes[] = User::where('nivel_acesso_id', 3)
                    ->where('sede_id', $sedeId)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $actividadesPorMes[] = Turma::where('sede_id', $sedeId)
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
                'actividadesPorMes',
                'isSecretario',
                'novosAlunosMes',
                'novosFormadoresMes',
                'novosAlunosSemana',
                'novosFormadoresSemana'
            ));
        } else {
            $totalTurmasDoMesActual = Turma::whereMonth('created_at', now()->month)->count();
            $totalUsuarios = User::count();
            $totalTurmas = Turma::count();
            $totalProfessores = User::where('nivel_acesso_id', 3)->count();
            $totalEstudantes = User::where('nivel_acesso_id', 4)->count();
            // Dados para os gráficos: contagem mensal de alunos, formadores e actividades (todas as sedes)
            $alunosPorMes = [];
            $formadoresPorMes = [];
            $actividadesPorMes = [];
            for ($i = 1; $i <= 12; $i++) {
                $alunosPorMes[] = User::where('nivel_acesso_id', 4)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $formadoresPorMes[] = User::where('nivel_acesso_id', 3)
                    ->whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
                $actividadesPorMes[] = Turma::whereMonth('created_at', $i)
                    ->whereYear('created_at', now()->year)
                    ->count();
            }
            return view('admin.index', compact(
                'totalTurmasDoMesActual',
                'totalUsuarios',
                'totalTurmas',
                'totalProfessores',
                'totalEstudantes',
                'alunosPorMes',
                'formadoresPorMes',
                'actividadesPorMes',
                'isSecretario'
            ));
        }
    }

   /*  public function index()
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
            $totalTurmasDoMesActual = Turma::whereMonth('created_at',now())->count();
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
                "totalTurmasDoMesActual",
                'totalUsuarios',
                'totalTurmas',
                'totalProfessores',
                'totalEstudantes',
                'alunosPorMes',
                'formadoresPorMes',
                'isSecretario'
            ));
        }
    } */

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
        $usuariosPorMeses = $this->getDataByMonth("users",true);
        $actividadesPorMeses = $this->getDataByMonth("actividades",true);
        $totalDeMembros = User::whereSedeId(Auth::user()->sede_id)->count();
        $provincia = Provincia::withCount("sedes")->find(Auth::user()->municipio->provincia->id);

        $numeroDeSedes = $provincia->sedes_count;
        $numeroDeSedesActivas =  Provincia::withCount([
        'sedes' => function ($query) {
            $query->where('status', 'ativo');
        }
        ])->whereId(Auth::user()->municipio->provincia->id)->get()->sum('sedes_count');
        $totalDeActividades = Actividade::whereSedeId(Auth::user()->sede_id)->whereMonth('created_at',now()->month)->count();
        return view('secretario.dashboard',compact('usuariosPorMeses',"actividadesPorMeses","totalDeMembros","totalDeActividades","numeroDeSedes","numeroDeSedesActivas"));
    }

}
