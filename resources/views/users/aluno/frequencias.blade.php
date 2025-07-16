@extends('users.aluno.layout_aluno')

@section('title', 'Minhas Frequências - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Minhas Frequências</h1>
            <p class="text-muted">Histórico de presenças</p>
        </div>
    </div>

    @if($matricula)
        <!-- Informações do Curso/Turma -->
        <div class="card shadow-sm mb-4 animated-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                            <i class="fas fa-graduation-cap fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h4 class="mb-3">Informações do Curso</h4>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <strong>Curso:</strong> {{ $curso->nome ?? 'N/A' }}
                            </div>
                            <div class="col-md-3 mb-2">
                                <strong>Turma:</strong> {{ $matricula->turma->nome ?? 'N/A' }}
                            </div>
                            <div class="col-md-3 mb-2">
                                <strong>Sede:</strong> {{ $user->sede->nome ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estatísticas - Apenas 2 cards -->
        <div class="row mb-4">
            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success text-white me-3"><i class="fas fa-check-circle fa-2x"></i></div>
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Presenças</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $presencas }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-danger text-white me-3"><i class="fas fa-times-circle fa-2x"></i></div>
                        <div>
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Ausências</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $ausencias }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Frequências -->
        <div class="card shadow-sm animated-card">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Histórico de Frequências
                </h6>
            </div>
            <div class="card-body">
                @if($frequencias->count() > 0)
                    <div class="row g-3">
                        @foreach($frequencias as $index => $frequencia)
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-0 shadow-sm h-100 animated-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-{{ $frequencia->status === 'Presente' ? 'success' : 'danger' }} rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="fas fa-{{ $frequencia->status === 'Presente' ? 'check' : 'times' }} text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ \Carbon\Carbon::parse($frequencia->data)->format('d/m/Y') }}</h6>
                                                <small class="text-muted">Sessão {{ $index + 1 }}</small>
                                            </div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted">Entrada</small>
                                                <p class="mb-0 fw-bold">{{ $frequencia->hora_entrada ?? 'N/A' }}</p>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Saída</small>
                                                <p class="mb-0 fw-bold">{{ $frequencia->hora_saida ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            @if($frequencia->status === 'Presente')
                                                <span class="badge bg-success w-100">
                                                    <i class="fas fa-check me-1"></i>Presente
                                                </span>
                                            @else
                                                <span class="badge bg-danger w-100">
                                                    <i class="fas fa-times me-1"></i>Ausente
                                                </span>
                                            @endif
                                        </div>
                                        @if($frequencia->observacoes)
                                            <small class="text-muted mt-2 d-block">
                                                <i class="fas fa-comment me-1"></i>{{ $frequencia->observacoes }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma frequência encontrada</h5>
                        <p class="text-muted">Ainda não há registros de frequência para você.</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card shadow-sm animated-card">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-warning">Você não está matriculado</h5>
                <p class="text-muted">Para ver suas frequências, você precisa estar matriculado em uma turma.</p>
                <a href="{{ route('aluno.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.animated-card {
    transition: box-shadow 0.3s, transform 0.3s;
}
.animated-card:hover {
    box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.15)!important;
    transform: translateY(-4px) scale(1.02);
}
.stat-card .stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-right: 1rem;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
</style>
@endsection 