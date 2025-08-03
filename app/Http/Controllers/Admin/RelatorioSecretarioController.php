<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actividade;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Frequencia;
use App\Models\Matricula;
use App\Models\Modulo;
use App\Models\Municipio;
use App\Models\NivelAcesso;
use App\Models\Provincia;
use App\Models\Sede;
use App\Models\SubModulo;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class RelatorioSecretarioController extends Controller
{
    public function indexSecretario()
    {
        $user = Auth::user();
        $municipio = Municipio::findOrFail($user->municipio_id);
        $provincia = Provincia::findOrFail($municipio->provincia_id);

        // Carregar apenas os níveis de acesso permitidos
        $niveisAcesso = NivelAcesso::all();

        // Carregar apenas as sedes do município do usuário
        $sedes = Sede::where('provincia_id', $user->municipio->provincia->id)->get();

        // Carregar turmas relacionadas às sedes do município
        $turmas = Turma::whereIn('sede_id', $sedes->pluck('id'))
            ->with('submodulo.modulo.curso')
            ->get();

        // Extrair cursos únicos das turmas
        $cursos = $turmas
            ->pluck('submodulo.modulo.curso')
            ->unique('id')
            ->values()
            ->map(function ($curso) {
                return [
                    'id' => $curso->id,
                    'nome' => $curso->nome,
                ];
            });

        // Carregar módulos relacionados aos cursos disponíveis
        $modulos = Modulo::whereIn('curso_id', $cursos->pluck('id'))->get();

        return view('secretario.relatorio.index', compact('sedes', 'cursos', 'turmas', 'niveisAcesso', 'modulos', 'provincia', 'municipio'));
    }

    private function gerarPDF($html, $titulo)
    {
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
        ]);

        $mpdf->SetTitle($titulo);
        $mpdf->SetAuthor(config('app.name'));
        $mpdf->SetCreator(config('app.name'));
        $mpdf->SetDisplayMode('fullpage');

        $mpdf->WriteHTML($html);

        return $mpdf;
    }

    public function alunosSecretario(Request $request)
    {
        $user = Auth::user();
        $query = User::where('nivel_acesso_id', 4) // Alunos
            ->where('municipio_id', $user->municipio_id);

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->sede_id !== 'todos') {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $alunos = $query->with('sede')->get();
<<<<<<< HEAD
        
        // Buscar o nível de acesso dos alunos
        $nivelAcesso = \App\Models\NivelAcesso::find(4);
        
        $html = view('secretario.relatorio.alunos', compact('alunos', 'nivelAcesso'))->render();
=======
        $html = view('secretario.relatorio.alunos', compact('alunos'))->render();
>>>>>>> morgado_prod_v1

        $mpdf = $this->gerarPDF($html, 'Relatório de Alunos');
        return $mpdf->Output('relatorio-alunos.pdf', 'D');
    }

    public function turmasSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $query = Turma::whereIn('sede_id', $sedes);

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->sede_id !== 'todos') {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->curso_id !== 'todos') {
            $query->whereHas('submodulo.modulo.curso', function($q) use ($request) {
                $q->where('id', $request->curso_id);
            });
        }

        $turmas = $query->with(['sede', 'submodulo.modulo.curso', 'user'])->get();
        $html = view('secretario.relatorio.turmas', compact('turmas'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Turmas');
        return $mpdf->Output('relatorio-turmas.pdf', 'D');
    }

    public function frequenciaSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $query = Frequencia::whereIn('turma_id', Turma::whereIn('sede_id', $sedes)->pluck('id'));

        // Filtros
        if ($request->turma_id !== 'todos') {
            $query->where('turma_id', $request->turma_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('data', [$request->data_inicio, $request->data_fim]);
        }

        $frequencias = $query->with(['user', 'turma'])->get();
        $html = view('secretario.relatorio.frequencia', compact('frequencias'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Frequência');
        return $mpdf->Output('relatorio-frequencia.pdf', 'D');
    }

    public function matriculasSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $query = Matricula::whereIn('turma_id', Turma::whereIn('sede_id', $sedes)->pluck('id'));

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->turma_id !== 'todos') {
            $query->where('turma_id', $request->turma_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $matriculas = $query->with(['user', 'turma'])->get();
        $html = view('secretario.relatorio.matriculas', compact('matriculas'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Matrículas');
        return $mpdf->Output('relatorio-matriculas.pdf', 'D');
    }

    public function avaliacoesSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $query = Avaliacao::whereIn('turma_id', Turma::whereIn('sede_id', $sedes)->pluck('id'));

        // Filtros
        if ($request->turma_id !== 'todos') {
            $query->where('turma_id', $request->turma_id);
        }

        if ($request->modulo_id !== 'todos') {
            $query->where('modulo_id', $request->modulo_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('data_avaliacao', [$request->data_inicio, $request->data_fim]);
        }

        $avaliacoes = $query->with(['turma', 'modulo', 'user'])->get();
        $html = view('secretario.relatorio.avaliacoes', compact('avaliacoes'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Avaliações');
        return $mpdf->Output('relatorio-avaliacoes.pdf', 'D');
    }

    public function modulosSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $cursos = Turma::whereIn('sede_id', $sedes)
            ->with('submodulo.modulo.curso')
            ->get()
            ->pluck('submodulo.modulo.curso')
            ->unique('id')
            ->pluck('id');
        $query = Modulo::whereIn('curso_id', $cursos);

        // Filtros
        if ($request->curso_id !== 'todos') {
            $query->where('curso_id', $request->curso_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $modulos = $query->with('curso')->get();
        $html = view('secretario.relatorio.modulos', compact('modulos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Módulos');
        return $mpdf->Output('relatorio-modulos.pdf', 'D');
    }

    public function submodulosSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $modulos = Turma::whereIn('sede_id', $sedes)
            ->with('submodulo.modulo')
            ->get()
            ->pluck('submodulo.modulo')
            ->unique('id')
            ->pluck('id');
        $query = SubModulo::whereIn('modulo_id', $modulos);

        // Filtros
        if ($request->modulo_id !== 'todos') {
            $query->where('modulo_id', $request->modulo_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $submodulos = $query->with('modulo')->get();
        $html = view('secretario.relatorio.submodulos', compact('submodulos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Submódulos');
        return $mpdf->Output('relatorio-submodulos.pdf', 'D');
    }

    public function cursosSecretario(Request $request)
    {
        $user = Auth::user();
        $sedes = Sede::where('municipio_id', $user->municipio_id)->pluck('id');
        $cursos = Turma::whereIn('sede_id', $sedes)
            ->with('submodulo.modulo.curso')
            ->get()
            ->pluck('submodulo.modulo.curso')
            ->unique('id')
            ->pluck('id');
        $query = Curso::whereIn('id', $cursos);

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $cursos = $query->get();
        $html = view('secretario.relatorio.cursos', compact('cursos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Cursos');
        return $mpdf->Output('relatorio-cursos.pdf', 'D');
    }

    public function sedesSecretario(Request $request)
    {
        $user = Auth::user();
        $query = Sede::where('municipio_id', $user->municipio_id);

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->tipo_de_sede !== 'todos') {
            $query->where('tipo_de_sede', $request->tipo_de_sede);
        }

        $sedes = $query->get();
        $html = view('secretario.relatorio.sedes', compact('sedes'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Sedes');
        return $mpdf->Output('relatorio-sedes.pdf', 'D');
    }

    public function actividadesSecretario(Request $request)
    {
        $user = Auth::user();
        $query = Actividade::whereIn('sede_id', Sede::where('municipio_id', $user->municipio_id)->pluck('id'));

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->sede_id !== 'todos') {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->periodo !== 'todos') {
            $now = now();
            switch ($request->periodo) {
                case 'futuras':
                    $query->where('data_inicio', '>', $now);
                    break;
                case 'passadas':
                    $query->where('data_fim', '<', $now);
                    break;
                case 'em_andamento':
                    $query->where('data_inicio', '<=', $now)
                        ->where('data_fim', '>=', $now);
                    break;
            }
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('data_inicio', [$request->data_inicio, $request->data_fim]);
        }

        $actividades = $query->with('sede')->orderBy('data_inicio')->get();
        $html = view('secretario.relatorio.actividades', compact('actividades'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Atividades');
        return $mpdf->Output('relatorio-actividades.pdf', 'D');
    }

    public function municipiosSecretario(Request $request)
    {
        $user = Auth::user();
        $query = Municipio::where('provincia_id', $user->municipio->provincia_id);

        // Filtros
        if ($request->municipio_id !== 'todos') {
            $query->where('id', $request->municipio_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $municipios = $query->with('provincia')->orderBy('nome')->get();
        $html = view('secretario.relatorio.municipios', compact('municipios'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Municípios');
        return $mpdf->Output('relatorio-municipios.pdf', 'D');
    }

    public function provinciasSecretario(Request $request)
    {
        $user = Auth::user();
        $query = Provincia::where('id', $user->municipio->provincia_id);

        // Filtros
        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $provincias = $query->orderBy('nome')->get();
        $html = view('secretario.relatorio.provincias', compact('provincias'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Províncias');
        return $mpdf->Output('relatorio-provincias.pdf', 'D');
    }
<<<<<<< HEAD

    public function usuariosSecretario(Request $request)
    {
        $user = Auth::user();
        $query = User::where('municipio_id', $user->municipio_id);

        // Filtros
        if ($request->nivel_acesso_id !== 'todos') {
            $query->where('nivel_acesso_id', $request->nivel_acesso_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        if ($request->sede_id !== 'todos') {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $usuarios = $query->with(['sede', 'nivelAcesso'])->get();
        
        // Buscar o nível de acesso se especificado
        $nivelAcesso = null;
        if ($request->nivel_acesso_id !== 'todos') {
            $nivelAcesso = \App\Models\NivelAcesso::find($request->nivel_acesso_id);
        }
        
        $html = view('secretario.relatorio.usuario', compact('usuarios', 'nivelAcesso'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Usuários');
        return $mpdf->Output('relatorio-usuarios.pdf', 'D');
    }
=======
>>>>>>> morgado_prod_v1
}
