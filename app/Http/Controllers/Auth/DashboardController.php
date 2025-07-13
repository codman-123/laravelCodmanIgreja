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
        $totalUsuarios = User::count();
        $totalUsuariosDoMesActual = User::whereMonth('created_at',now()->month)->count();
        $totalTurmas = Turma::count();
        $totalTurmasDoMesActual = Turma::whereMonth('created_at',now()->month)->count();
        $totalProfessores = User::where('nivel_acesso_id', 3)->count();
        $totalEstudantes = User::where('nivel_acesso_id', 4)->count();
        $totalEstudantesDoMesActual = User::where('nivel_acesso_id', 4)->whereMonth('created_at',now()->month)->count();
        
        $usuariosPorMeses = $this->getDataByMonth("users");
        $actividadesPorMeses = $this->getDataByMonth("actividades");
        return view('admin.index', compact(
            'usuariosPorMeses',"actividadesPorMeses",
            'totalUsuarios',
            'totalUsuariosDoMesActual',
            'totalTurmas',
            'totalTurmasDoMesActual',
            'totalProfessores',
            'totalEstudantes',
            'totalEstudantesDoMesActual'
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
