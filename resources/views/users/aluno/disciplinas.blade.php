@extends('users.aluno.layout_aluno')

@section('title', 'Minhas Disciplinas - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Minhas Disciplinas</h1>
            <p class="text-muted">Disciplinas da sua turma</p>
        </div>
    </div>

    @if($matricula)
        <!-- Informações da Turma -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Turma:</strong> {{ $turma->nome }}
                    </div>
                    <div class="col-md-3">
                        <strong>Curso:</strong> {{ $turma->curso->nome ?? 'N/A' }}
                    </div>
                    <div class="col-md-3">
                        <strong>Capacidade:</strong> {{ $turma->capacidade ?? 'N/A' }}
                    </div>
                    <div class="col-md-3">
                        <strong>Status:</strong> 
                        <span class="badge bg-success">Ativa</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Disciplinas -->
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Disciplinas da Turma</h6>
            </div>
            <div class="card-body">
                @if($submodulos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Disciplina</th>
                                    <th>Descrição</th>
                                    <th>Módulo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submodulos as $index => $submodulo)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $submodulo->nome }}</strong>
                                        </td>
                                        <td>{{ $submodulo->descricao ?? 'Sem descrição' }}</td>
                                        <td>{{ $submodulo->modulo->nome ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">Ativa</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma disciplina encontrada</h5>
                        <p class="text-muted">Ainda não há disciplinas cadastradas para esta turma.</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-warning">Você não está matriculado</h5>
                <p class="text-muted">Para ver suas disciplinas, você precisa estar matriculado em uma turma.</p>
                <a href="{{ route('aluno.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.text-gray-800 {
    color: #5a5c69 !important;
}
</style>
@endsection 