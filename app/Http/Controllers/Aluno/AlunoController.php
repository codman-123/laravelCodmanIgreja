<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Matricula;
use App\Models\Avaliacao;
use App\Models\Frequencia;
use App\Models\Actividade;
use App\Models\Turma;
use App\Models\SubModulo;

class AlunoController extends Controller
{

    public function dashboard()
    {
        $user = Auth::user();
        
        // Buscar matrícula do aluno
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        // Estatísticas básicas
        $totalAvaliacoes = 0;
        $totalFrequencias = 0;
        $presenca = 0;
        
        if ($matricula) {
            $turma = Turma::find($matricula->turma_id);
            
            // Buscar avaliações da turma do aluno
            $avaliacoes = Avaliacao::where('turma_id', $matricula->turma_id)->get();
            $totalAvaliacoes = $avaliacoes->count();
            
            // Buscar frequências do aluno
            $frequencias = Frequencia::where('user_id', $user->id)->get();
            $totalFrequencias = $frequencias->count();
            
            // Calcular percentual de presença
            $totalSessoes = $frequencias->count();
            $presencas = $frequencias->where('status', 'Presente')->count();
            $presenca = $totalSessoes > 0 ? round(($presencas / $totalSessoes) * 100, 2) : 0;
        }
        
        // Buscar atividades recentes
        $actividades = Actividade::where('sede_id', $user->sede_id)
            ->orderBy('data_inicio', 'desc')
            ->limit(5)
            ->get();
        
        return view('users.aluno.dashboard', compact(
            'user', 
            'matricula', 
            'totalAvaliacoes', 
            'totalFrequencias', 
            'presenca', 
            'actividades'
        ));
    }

    public function perfil()
    {
        $user = Auth::user()->load(['nivel_academico', 'nivel_acesso', 'sede', 'municipio']);
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        // Buscar informações do curso através da relação turma -> submódulo -> módulo -> curso
        $curso = null;
        if ($matricula && $matricula->turma) {
            $turma = $matricula->turma;
            if ($turma->submodulo && $turma->submodulo->modulo) {
                $curso = $turma->submodulo->modulo->curso;
            }
        }
        
        return view('users.aluno.perfil', compact('user', 'matricula', 'curso'));
    }

    public function editarPerfil(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'sobrenome' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telefone' => 'required|string|max:20',
            'data_nascimento' => 'required|date',
            'genero' => 'required|in:Masculino,Feminino',
            'bi' => 'required|string|max:20',
        ]);
        
        $user->update($request->only([
            'name', 'sobrenome', 'email', 'telefone', 
            'data_nascimento', 'genero', 'bi'
        ]));
        
        return redirect()->route('aluno.perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function disciplinas()
    {
        $user = Auth::user();
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        if (!$matricula) {
            return redirect()->route('aluno.dashboard')->with('warning', 'Você não está matriculado em nenhuma turma.');
        }
        
        $turma = Turma::find($matricula->turma_id);
        $submodulos = SubModulo::where('turma_id', $matricula->turma_id)->get();
        
        return view('users.aluno.disciplinas', compact('user', 'matricula', 'turma', 'submodulos'));
    }

    public function avaliacoes()
    {
        $user = Auth::user();
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        if (!$matricula) {
            return redirect()->route('aluno.dashboard')->with('warning', 'Você não está matriculado em nenhuma turma.');
        }
        
        // Buscar avaliações da turma do aluno
        $avaliacoes = Avaliacao::where('turma_id', $matricula->turma_id)
            ->with(['tipoAvaliacao', 'submodulo'])
            ->orderBy('data_avaliacao', 'desc')
            ->get();
        
        return view('users.aluno.avaliacoes', compact('user', 'matricula', 'avaliacoes'));
    }

    public function frequencias()
    {
        $user = Auth::user();
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        if (!$matricula) {
            return redirect()->route('aluno.dashboard')->with('warning', 'Você não está matriculado em nenhuma turma.');
        }
        
        // Buscar informações do curso através da relação turma -> submódulo -> módulo -> curso
        $curso = null;
        if ($matricula && $matricula->turma) {
            $turma = $matricula->turma;
            if ($turma->submodulo && $turma->submodulo->modulo) {
                $curso = $turma->submodulo->modulo->curso;
            }
        }
        
        // Buscar frequências do aluno
        $frequencias = Frequencia::where('user_id', $user->id)
            ->with(['turma'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calcular estatísticas
        $totalSessoes = $frequencias->count();
        $presencas = $frequencias->where('status', 'Presente')->count();
        $ausencias = $frequencias->where('status', 'Ausente')->count();
        $percentualPresenca = $totalSessoes > 0 ? round(($presencas / $totalSessoes) * 100, 2) : 0;
        
        return view('users.aluno.frequencias', compact(
            'user', 
            'matricula', 
            'curso',
            'frequencias', 
            'totalSessoes', 
            'presencas', 
            'ausencias', 
            'percentualPresenca'
        ));
    }

    public function actividades()
    {
        $user = Auth::user();
        
        // Buscar atividades da sede do aluno
        $actividades = Actividade::where('sede_id', $user->sede_id)
            ->orderBy('data_inicio', 'desc')
            ->get();
        
        return view('users.aluno.actividades', compact('user', 'actividades'));
    }
} 