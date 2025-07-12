<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
        
        // Log para debug
        \Log::info('Dados recebidos no editarPerfil:', $request->all());
        \Log::info('Arquivo recebido:', ['tem_arquivo' => $request->hasFile('foto_perfil') ? 'Sim' : 'Não']);

        // Se for apenas upload de foto (nenhum outro campo além de _token e foto_perfil)
        if ($request->hasFile('foto_perfil') && count($request->all()) <= 2) {
            \Log::info('Processando apenas upload de foto');
            $request->validate([
                'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $foto = $request->file('foto_perfil');
            \Log::info('Arquivo válido:', ['name' => $foto->getClientOriginalName(), 'size' => $foto->getSize()]);
            $path = $foto->store('fotos_perfil', 'public');
            \Log::info('Arquivo salvo em:', ['path' => $path]);
            $user->update(['foto_perfil' => $path]);
            return redirect()->route('aluno.perfil')->with('success', 'Foto de perfil atualizada com sucesso!');
        }

        // Validação normal do formulário completo
        $request->validate([
            'name' => 'required|string|max:255',
            'sobrenome' => 'required|string|max:255',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telefone' => 'required|string|max:20',
            'data_nascimento' => 'required|date',
            'genero' => 'required|in:Masculino,Feminino',
            'bi' => 'required|string|max:20',
            'nivel_academico_id' => 'required|exists:nivel_academicos,id',
        ]);
        
        $data = $request->only([
            'name', 'sobrenome', 'email', 'telefone', 
            'data_nascimento', 'genero', 'bi', 'nivel_academico_id'
        ]);
        
        if ($request->hasFile('foto_perfil')) {
            $foto = $request->file('foto_perfil');
            $path = $foto->store('fotos_perfil', 'public');
            $data['foto_perfil'] = $path;
        }
        
        $user->update($data);
        
        return redirect()->route('aluno.perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function disciplinas()
    {
        $user = Auth::user();
        $matricula = Matricula::where('user_id', $user->id)->first();
        
        if (!$matricula) {
            return redirect()->route('aluno.dashboard')->with('warning', 'Você não está matriculado em nenhuma turma.');
        }
        $curso = null;
        if ($matricula && $matricula->turma) {
            $turma = $matricula->turma;
            if ($turma->submodulo && $turma->submodulo->modulo) {
                $curso = $turma->submodulo->modulo->curso;
            }
        }
        $turma = Turma::with('submodulo')->find($matricula->turma_id);
        // Buscar o submodulo da turma do aluno
        $submodulo = $turma->submodulo;
        return view('users.aluno.disciplinas', compact('user', 'matricula', 'turma', 'submodulo', 'curso'));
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
            ->with(['tipoAvaliacao', 'nota', 'turma.submodulo'])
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
        // Buscar atividades da sede do aluno que ainda não passaram da data_fim
        $actividades = \App\Models\Actividade::where('sede_id', $user->sede_id)
            ->where(function($query) {
                $query->whereNull('data_fim')
                      ->where('data_inicio', '>=', now())
                  ->orWhere(function($q) {
                      $q->whereNotNull('data_fim')
                        ->where('data_fim', '>=', now());
                  });
            })
            ->orderBy('data_inicio', 'asc')
            ->get();
        return view('users.aluno.actividades', compact('user', 'actividades'));
    }
} 