@extends('users.aluno.layout_aluno')

@section('title', 'Atividades - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Atividades</h1>
            <p class="text-muted">Atividades da sua sede</p>
        </div>
    </div>

    <!-- Informações da Sede -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Sede:</strong> {{ $user->sede->nome ?? 'N/A' }}
                </div>
                <div class="col-md-3">
                    <strong>Total de Atividades:</strong> {{ $actividades->count() }}
                </div>
                <div class="col-md-3">
                    <strong>Próxima Atividade:</strong> 
                    @php
                        $proximaAtividade = $actividades->where('data_inicio', '>=', now())->sortBy('data_inicio')->first();
                    @endphp
                    {{ $proximaAtividade ? \Carbon\Carbon::parse($proximaAtividade->data_inicio)->format('d/m/Y') : 'Nenhuma' }}
                </div>
                <div class="col-md-3">
                    <strong>Status:</strong> 
                    <span class="badge bg-success">Ativo</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Próximas Atividades -->
    @php
        $proximasAtividades = $actividades->where('data_inicio', '>=', now())->sortBy('data_inicio')->take(6);
    @endphp
    @if($proximasAtividades->count() > 0)
        <div class="card shadow-sm mb-4">
            <div class="card-header py-3 bg-success text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-calendar-plus me-2"></i>
                    Próximas Atividades
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($proximasAtividades as $actividade)
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="card border-success h-100 shadow-sm">
                                <div class="card-header bg-success text-white py-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-calendar-check me-1"></i>
                                        {{ $actividade->nome }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($actividade->descricao)
                                        <p class="card-text text-muted mb-3">
                                            {{ Str::limit($actividade->descricao, 120) }}
                                        </p>
                                    @endif
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <i class="fas fa-calendar text-success mb-1"></i>
                                                <div class="small text-muted">Data</div>
                                                <strong>{{ \Carbon\Carbon::parse($actividade->data_inicio)->format('d/m/Y') }}</strong>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <i class="fas fa-clock text-success mb-1"></i>
                                            <div class="small text-muted">Hora</div>
                                            <strong>{{ \Carbon\Carbon::parse($actividade->horario_inicio)->format('H:i') }}</strong>
                                        </div>
                                    </div>
                                    @if($actividade->local)
                                        <div class="mt-3 text-center">
                                            <i class="fas fa-map-marker-alt text-success me-1"></i>
                                            <small class="text-muted">{{ $actividade->local }}</small>
                                        </div>
                                    @endif
                                    <div class="mt-3 text-center">
                                        <span class="badge bg-success">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($actividade->data_inicio . ' ' . $actividade->horario_inicio)->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Atividades Recentes -->
    @php
        $atividadesRecentes = $actividades->where('data_inicio', '<', now())->sortByDesc('data_inicio')->take(6);
    @endphp
    @if($atividadesRecentes->count() > 0)
        <div class="card shadow-sm">
            <div class="card-header py-3 bg-secondary text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-history me-2"></i>
                    Atividades Recentes
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($atividadesRecentes as $actividade)
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="card border-secondary h-100 shadow-sm">
                                <div class="card-header bg-secondary text-white py-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-check-circle me-1"></i>
                                        {{ $actividade->nome }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($actividade->descricao)
                                        <p class="card-text text-muted mb-3">
                                            {{ Str::limit($actividade->descricao, 120) }}
                                        </p>
                                    @endif
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <i class="fas fa-calendar text-secondary mb-1"></i>
                                                <div class="small text-muted">Data</div>
                                                <strong>{{ \Carbon\Carbon::parse($actividade->data_inicio)->format('d/m/Y') }}</strong>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <i class="fas fa-clock text-secondary mb-1"></i>
                                            <div class="small text-muted">Hora</div>
                                            <strong>{{ \Carbon\Carbon::parse($actividade->horario_inicio)->format('H:i') }}</strong>
                                        </div>
                                    </div>
                                    @if($actividade->local)
                                        <div class="mt-3 text-center">
                                            <i class="fas fa-map-marker-alt text-secondary me-1"></i>
                                            <small class="text-muted">{{ $actividade->local }}</small>
                                        </div>
                                    @endif
                                    <div class="mt-3 text-center">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-check me-1"></i>
                                            Concluída há {{ \Carbon\Carbon::parse($actividade->data_inicio)->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Mensagem quando não há atividades -->
    @if($actividades->count() == 0)
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma atividade encontrada</h5>
                <p class="text-muted">Ainda não há atividades cadastradas para sua sede.</p>
            </div>
        </div>
    @endif
</div>

<style>
.text-gray-800 {
    color: #5a5c69 !important;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.border-end {
    border-right: 1px solid #dee2e6 !important;
}
</style>
@endsection 