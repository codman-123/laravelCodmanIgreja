<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actividade;
use App\Models\User;
use App\Models\Turma;
use App\Models\Frequencia;
use App\Models\Matricula;
use App\Models\Modulo;
use App\Models\NivelAcesso;
use App\Models\Submodulo;
use App\Models\Curso;
use App\Models\Sede;
use App\Models\Avaliacao;
use App\Models\Municipio;
use App\Models\Provincia;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class RelatorioController extends Controller
{
    public function index()
    {
        $niveisAcesso = NivelAcesso::all();
        $provincias=Provincia::all();
        $modulos = Modulo::all();
        $sedes = User::where('nivel_acesso_id', 1)->get(); // Considerando que sedes têm nível_acesso_id = 1
        $turmas = Turma::with('submodulo.modulo.curso')->get();

        // Extrair os cursos únicos das turmas carregadas
        $cursos = $turmas
            ->pluck('submodulo.modulo.curso') // pluck dos cursos
            ->unique('id') // eliminar cursos duplicados
            ->values() // resetar as chaves do array
            ->map(function ($curso) {
                return [
                    'id' => $curso->id,
                    'nome' => $curso->nome,
                ];
            });

        return view('admin.menu.relatorio.index', compact('sedes', 'cursos', 'turmas', 'niveisAcesso', 'modulos','provincias'));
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

    public function alunos(Request $request)
    {
        $query = User::where('nivel_acesso_id', 4); // Considerando que alunos têm nível_acesso_id = 4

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
        
        $html = view('admin.menu.relatorio.alunos', compact('alunos', 'nivelAcesso'))->render();
=======
        $html = view('admin.menu.relatorio.alunos', compact('alunos'))->render();
>>>>>>> morgado_prod_v1

        $mpdf = $this->gerarPDF($html, 'Relatório de Alunos');
        return $mpdf->Output('relatorio-alunos.pdf', 'D');
    }

    public function turmas(Request $request)
    {
        $query = Turma::query();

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
        $html = view('admin.menu.relatorio.turmas', compact('turmas'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Turmas');
        return $mpdf->Output('relatorio-turmas.pdf', 'D');
    }

    public function frequencia(Request $request)
    {
        $query = Frequencia::query();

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
        $html = view('admin.menu.relatorio.frequencia', compact('frequencias'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Frequência');
        return $mpdf->Output('relatorio-frequencia.pdf', 'D');
    }

    public function matriculas(Request $request)
    {
        $query = Matricula::query();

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
        $html = view('admin.menu.relatorio.matriculas', compact('matriculas'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Matrículas');
        return $mpdf->Output('relatorio-matriculas.pdf', 'D');
    }

    public function avaliacoes(Request $request)
    {
        $query = Avaliacao::query();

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
        $html = view('admin.menu.relatorio.avaliacoes', compact('avaliacoes'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Avaliações');
        return $mpdf->Output('relatorio-avaliacoes.pdf', 'D');
    }

    public function modulos(Request $request)
    {
        $query = Modulo::query();

        // Filtros
        if ($request->curso_id !== 'todos') {
            $query->where('curso_id', $request->curso_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $modulos = $query->with('curso')->get();
        $html = view('admin.menu.relatorio.modulos', compact('modulos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Módulos');
        return $mpdf->Output('relatorio-modulos.pdf', 'D');
    }

    public function submodulos(Request $request)
    {
        $query = Submodulo::query();

        // Filtros
        if ($request->modulo_id !== 'todos') {
            $query->where('modulo_id', $request->modulo_id);
        }

        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $submodulos = $query->with('modulo')->get();
        $html = view('admin.menu.relatorio.submodulos', compact('submodulos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Submódulos');
        return $mpdf->Output('relatorio-submodulos.pdf', 'D');
    }

    public function cursos(Request $request)
    {
        $query = Curso::query();

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $cursos = $query->get();
        $html = view('admin.menu.relatorio.cursos', compact('cursos'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Cursos');
        return $mpdf->Output('relatorio-cursos.pdf', 'D');
    }

    public function sedes(Request $request)
    {
        $query = Sede::query();

        // Filtros
        if ($request->status !== 'todos') {
            $query->where('status', $request->status);
        }

        $sedes = $query->get();
        $html = view('admin.menu.relatorio.sedes', compact('sedes'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Sedes');
        return $mpdf->Output('relatorio-sedes.pdf', 'D');
    }

    public function actividades(Request $request)
    {
        $query = Actividade::query();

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
        $html = view('admin.menu.relatorio.actividades', compact('actividades'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Atividades');
        return $mpdf->Output('relatorio-actividades.pdf', 'D');
    }

    public function municipios(Request $request)
    {
        $query = Municipio::query();

        // Filtros
        if ($request->provincia_id !== 'todos') {
            $query->where('provincia_id', $request->provincia_id);
        }

        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $municipios = $query->with('provincia')->orderBy('nome')->get();
        $html = view('admin.menu.relatorio.municipios', compact('municipios'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Municípios');
        return $mpdf->Output('relatorio-municipios.pdf', 'D');
    }

    public function provincias(Request $request)
    {
        $query = Provincia::query();

        // Filtros
        if ($request->data_inicio && $request->data_fim) {
            $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
        }

        $provincias = $query->orderBy('nome')->get();
        $html = view('admin.menu.relatorio.provincias', compact('provincias'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Províncias');
        return $mpdf->Output('relatorio-provincias.pdf', 'D');
    }

<<<<<<< HEAD
    public function usuarios(Request $request)
    {
        $query = User::query();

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
        
        $html = view('admin.menu.relatorio.usuario', compact('usuarios', 'nivelAcesso'))->render();

        $mpdf = $this->gerarPDF($html, 'Relatório de Usuários');
        return $mpdf->Output('relatorio-usuarios.pdf', 'D');
    }

=======
>>>>>>> morgado_prod_v1
}
