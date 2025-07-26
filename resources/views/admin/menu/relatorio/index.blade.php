@extends('admin.layout')

@section('title', 'Dashboard - Relatórios')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Relatórios</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Relatórios</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <!-- Seleção de Tipo de Relatório -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Selecione o Tipo de Relatório</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn active" data-type="alunos">
                            <i class="fas fa-users me-2"></i> Usuários
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="turmas">
                            <i class="fas fa-chalkboard-teacher me-2"></i> Turmas
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="frequencia">
                            <i class="fas fa-clipboard-check me-2"></i> Frequência
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="matriculas">
                            <i class="fas fa-id-card me-2"></i> Matrículas
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="avaliacoes">
                            <i class="fas fa-star me-2"></i> Avaliações
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="modulos">
                            <i class="fas fa-book me-2"></i> Módulos
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="submodulos">
                            <i class="fas fa-book-open me-2"></i> Submódulos
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="actividades">
                            <i class="fas fa-calendar-alt me-2"></i> Atividades
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="cursos">
                            <i class="fas fa-graduation-cap me-2"></i> Cursos
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="municipios">
                            <i class="fas fa-map-marker-alt me-2"></i> Munícipios
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="provincias">
                            <i class="fas fa-map me-2"></i> Províncias
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100 report-type-btn" data-type="sedes">
                            <i class="fas fa-building me-2"></i> Sedes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulários de Filtro -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0" id="report-title text-white">Relatório de Usuários</h5>
            </div>
            <div class="card-body">
                <!-- Alunos -->
                <form id="alunos-form" class="report-form" action="{{ route('admin.relatorios.alunos') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="aluno_status" class="form-label">Status do usuário</label>
                            <select class="form-select" id="aluno_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativos</option>
                                <option value="inativo">Inativos</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="aluno_sede" class="form-label">Sede</label>
                            <select class="form-select" id="aluno_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="aluno_nivel" class="form-label">Tipo de usuário</label>
                            <select class="form-select" id="aluno_nivel" name="nivel_acesso_id">
                                <option value="todos">Todos</option>
                                @foreach($niveisAcesso as $nivel)
                                    @if($nivel->nome != 'Presidente')
                                        <option value="{{ $nivel->id }}">{{ $nivel->nome }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="aluno_data_inicio" class="form-label">Data de Nascimento (Início)</label>
                            <input type="date" class="form-control" id="aluno_data_inicio" name="data_nascimento_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="aluno_data_fim" class="form-label">Data de Nascimento (Fim)</label>
                            <input type="date" class="form-control" id="aluno_data_fim" name="data_nascimento_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Turmas -->
                <form id="turmas-form" class="report-form d-none" action="{{ route('admin.relatorios.turmas') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="turma_status" class="form-label">Status da Turma</label>
                            <select class="form-select" id="turma_status" name="status">
                                <option value="todos">Todas</option>
                                <option value="ativo">Ativas</option>
                                <option value="inativo">Inativas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="turma_sede" class="form-label">Sede</label>
                            <select class="form-select" id="turma_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="turma_curso" class="form-label">Curso</label>
                            <select class="form-select" id="turma_curso" name="curso_id">
                                <option value="todos">Todos os Cursos</option>
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso['id'] }}">{{ $curso['nome'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Frequência -->
                <form id="frequencia-form" class="report-form d-none" action="{{ route('admin.relatorios.frequencia') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="frequencia_turma" class="form-label">Turma</label>
                            <select class="form-select" id="frequencia_turma" name="turma_id">
                                <option value="todos">Todas as Turmas</option>
                                @foreach($turmas as $turma)
                                    <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="frequencia_status" class="form-label">Status de Presença</label>
                            <select class="form-select" id="frequencia_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="Presente">Presentes</option>
                                <option value="Ausente">Ausentes</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="frequencia_sede" class="form-label">Sede</label>
                            <select class="form-select" id="frequencia_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="frequencia_data_inicio" class="form-label">Data (Início)</label>
                            <input type="date" class="form-control" id="frequencia_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="frequencia_data_fim" class="form-label">Data (Fim)</label>
                            <input type="date" class="form-control" id="frequencia_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Matrículas -->
                <form id="matriculas-form" class="report-form d-none" action="{{ route('admin.relatorios.matriculas') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="matricula_status" class="form-label">Status</label>
                            <select class="form-select" id="matricula_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativas</option>
                                <option value="inativo">Inativas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="matricula_turma" class="form-label">Turma</label>
                            <select class="form-select" id="matricula_turma" name="turma_id">
                                <option value="todos">Todas as Turmas</option>
                                @foreach($turmas as $turma)
                                    <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="matricula_sede" class="form-label">Sede</label>
                            <select class="form-select" id="matricula_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="matricula_data_inicio" class="form-label">Data de Matrícula (Início)</label>
                            <input type="date" class="form-control" id="matricula_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="matricula_data_fim" class="form-label">Data de Matrícula (Fim)</label>
                            <input type="date" class="form-control" id="matricula_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Avaliações -->
                <form id="avaliacoes-form" class="report-form d-none" action="{{ route('admin.relatorios.avaliacoes') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="avaliacao_status" class="form-label">Status</label>
                            <select class="form-select" id="avaliacao_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="1">Ativas</option>
                                <option value="0">Inativas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="avaliacao_turma" class="form-label">Turma</label>
                            <select class="form-select" id="avaliacao_turma" name="turma_id">
                                <option value="todos">Todas as Turmas</option>
                                @foreach($turmas as $turma)
                                    <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="avaliacao_curso" class="form-label">Curso</label>
                            <select class="form-select" id="avaliacao_curso" name="curso_id">
                                <option value="todos">Todos os Cursos</option>
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso['id'] }}">{{ $curso['nome'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="avaliacao_data_inicio" class="form-label">Data da Avaliação (Início)</label>
                            <input type="date" class="form-control" id="avaliacao_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="avaliacao_data_fim" class="form-label">Data da Avaliação (Fim)</label>
                            <input type="date" class="form-control" id="avaliacao_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Módulos -->
                <form id="modulos-form" class="report-form d-none" action="{{ route('admin.relatorios.modulos') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="modulo_status" class="form-label">Status</label>
                            <select class="form-select" id="modulo_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativos</option>
                                <option value="inativo">Inativos</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="modulo_sede" class="form-label">Sede</label>
                            <select class="form-select" id="modulo_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="modulo_curso" class="form-label">Curso</label>
                            <select class="form-select" id="modulo_curso" name="curso_id">
                                <option value="todos">Todos os Cursos</option>
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso['id'] }}">{{ $curso['nome'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Submódulos -->
                <form id="submodulos-form" class="report-form d-none" action="{{ route('admin.relatorios.submodulos') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="submodulo_status" class="form-label">Status</label>
                            <select class="form-select" id="submodulo_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativos</option>
                                <option value="inativo">Inativos</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="submodulo_sede" class="form-label">Sede</label>
                            <select class="form-select" id="submodulo_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="submodulo_modulo" class="form-label">Módulo</label>
                            <select class="form-select" id="submodulo_modulo" name="modulo_id">
                                <option value="todos">Todos os Módulos</option>
                                @foreach($modulos as $modulo)
                                    <option value="{{ $modulo->id }}">{{ $modulo->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Atividades -->
                <form id="actividades-form" class="report-form d-none" action="{{ route('admin.relatorios.actividades') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="actividade_status" class="form-label">Status</label>
                            <select class="form-select" id="actividade_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="1">Ativas</option>
                                <option value="0">Inativas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="actividade_sede" class="form-label">Sede</label>
                            <select class="form-select" id="actividade_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="actividade_periodo" class="form-label">Período</label>
                            <select class="form-select" id="actividade_periodo" name="periodo">
                                <option value="todos">Todos</option>
                                <option value="futuras">Futuras</option>
                                <option value="passadas">Passadas</option>
                                <option value="em_andamento">Em andamento</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="actividade_data_inicio" class="form-label">Data de Início (Início)</label>
                            <input type="date" class="form-control" id="actividade_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="actividade_data_fim" class="form-label">Data de Início (Fim)</label>
                            <input type="date" class="form-control" id="actividade_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Cursos -->
                <form id="cursos-form" class="report-form d-none" action="{{ route('admin.relatorios.cursos') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="curso_status" class="form-label">Status</label>
                            <select class="form-select" id="curso_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativos</option>
                                <option value="inativo">Inativos</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="curso_sede" class="form-label">Sede</label>
                            <select class="form-select" id="curso_sede" name="sede_id">
                                <option value="todos">Todas as Sedes</option>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="curso_duracao" class="form-label">Duração</label>
                            <select class="form-select" id="curso_duracao" name="duracao">
                                <option value="todos">Todas</option>
                                <option value="3 meses">3 meses</option>
                                <option value="6 meses">6 meses</option>
                                <option value="1 ano">1 ano</option>
                                <option value="2 anos">2 anos</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Municípios -->
                <form id="municipios-form" class="report-form d-none" action="{{ route('admin.relatorios.municipios') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="municipio_provincia" class="form-label">Província</label>
                            <select class="form-select" id="municipio_provincia" name="provincia_id">
                                <option value="todos">Todas as Províncias</option>
                                @foreach($provincias as $provincia)
                                    <option value="{{ $provincia->id }}">{{ $provincia->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="municipio_data_inicio" class="form-label">Data de Criação (Início)</label>
                            <input type="date" class="form-control" id="municipio_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="municipio_data_fim" class="form-label">Data de Criação (Fim)</label>
                            <input type="date" class="form-control" id="municipio_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Províncias -->
                <form id="provincias-form" class="report-form d-none" action="{{ route('admin.relatorios.provincias') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="provincia_data_inicio" class="form-label">Data de Criação (Início)</label>
                            <input type="date" class="form-control" id="provincia_data_inicio" name="data_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="provincia_data_fim" class="form-label">Data de Criação (Fim)</label>
                            <input type="date" class="form-control" id="provincia_data_fim" name="data_fim">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>

                <!-- Sedes -->
                <form id="sedes-form" class="report-form d-none" action="{{ route('admin.relatorios.sedes') }}" method="GET" target="_blank">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="sede_status" class="form-label">Status</label>
                            <select class="form-select" id="sede_status" name="status">
                                <option value="todos">Todos</option>
                                <option value="ativo">Ativas</option>
                                <option value="inativo">Inativas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="sede_provincia" class="form-label">Província</label>
                            <select class="form-select" id="sede_provincia" name="provincia_id">
                                <option value="todos">Todas as Províncias</option>
                                @foreach($provincias as $provincia)
                                    <option value="{{ $provincia->id }}">{{ $provincia->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="sede_tipo" class="form-label">Tipo de Sede</label>
                            <select class="form-select" id="sede_tipo" name="tipo_de_sede">
                                <option value="todos">Todos</option>
                                <option value="Principal">Principal</option>
                                <option value="Secundária">Secundária</option>
                                <option value="Regional">Regional</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Gerar Relatório</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }

    .form-label {
        font-weight: 500;
        color: #495057;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        font-weight: 500;
        padding: 8px 20px;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .btn-outline-success {
        font-weight: 500;
        padding: 8px 20px;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
    }

    .btn-outline-success.active {
        background-color: #28a745;
        color: white;
    }

    .breadcrumb {
        background-color: transparent;
        padding: 0;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }

    .report-form {
        transition: opacity 0.3s ease;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuração inicial dos datepickers
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);

    // Formatar datas para YYYY-MM-DD
    function formatDate(date) {
        const d = new Date(date);
        let month = '' + (d.getMonth() + 1);
        let day = '' + d.getDate();
        const year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');
    }

    // Definir valores padrão para os campos de data
    document.querySelectorAll('[id$="_data_inicio"], [id$="_data_nascimento_inicio"]').forEach(el => {
        el.value = formatDate(firstDay);
    });

    document.querySelectorAll('[id$="_data_fim"], [id$="_data_nascimento_fim"]').forEach(el => {
        el.value = formatDate(today);
    });

    // Validação de datas (data fim não pode ser menor que data início)
    document.querySelectorAll('[id$="_inicio"]').forEach(inicio => {
        const fimId = inicio.id.replace('inicio', 'fim');
        const fim = document.getElementById(fimId);

        inicio.addEventListener('change', function() {
            if (fim.value && new Date(fim.value) < new Date(this.value)) {
                fim.value = this.value;
            }
        });
    });

    document.querySelectorAll('[id$="_fim"]').forEach(fim => {
        const inicioId = fim.id.replace('fim', 'inicio');
        const inicio = document.getElementById(inicioId);

        fim.addEventListener('change', function() {
            if (inicio.value && new Date(this.value) < new Date(inicio.value)) {
                alert('A data final não pode ser anterior à data inicial');
                this.value = inicio.value;
            }
        });
    });

    // Controle dos botões de tipo de relatório
    const reportTypeButtons = document.querySelectorAll('.report-type-btn');
    const reportForms = document.querySelectorAll('.report-form');
    const reportTitle = document.getElementById('report-title');

    const reportTitles = {
        'alunos': 'Relatório de Usuários',
        'turmas': 'Relatório de Turmas',
        'frequencia': 'Relatório de Frequência',
        'matriculas': 'Relatório de Matrículas',
        'avaliacoes': 'Relatório de Avaliações',
        'modulos': 'Relatório de Módulos',
        'submodulos': 'Relatório de Submódulos',
        'actividades': 'Relatório de Atividades',
        'cursos': 'Relatório de Cursos',
        'municipios': 'Relatório de Municípios',
        'provincias': 'Relatório de Províncias',
        'sedes': 'Relatório de Sedes'
    };

    reportTypeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const reportType = this.dataset.type;
            
            // Atualizar botões ativos
            reportTypeButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Atualizar formulário visível
            reportForms.forEach(form => form.classList.add('d-none'));
            document.getElementById(`${reportType}-form`).classList.remove('d-none');
            
            // Atualizar título
            reportTitle.textContent = reportTitles[reportType] || 'Relatório';
        });
    });
});
</script>
@endpush