@extends('users.aluno.layout_aluno')

@section('title', 'Painel de Controle - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Painel de Controle</h1>
            <p class="text-muted">Bem-vindo ao seu painel de controle</p>
        </div>
        <div class="text-end">
            <p class="mb-0 text-muted">Último acesso</p>
            <p class="mb-0 fw-bold">{{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- Cards de Estatísticas -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                <div class="card-body d-flex align-items-center justify-content-start">
                    <div class="stat-icon bg-primary text-white me-3">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Avaliações</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalAvaliacoes }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                <div class="card-body d-flex align-items-center justify-content-start">
                    <div class="stat-icon bg-success text-white me-3">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Frequências</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalFrequencias }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                <div class="card-body d-flex align-items-center justify-content-start">
                    <div class="stat-icon bg-info text-white me-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Presença</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $presenca }}%</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100 py-2 animated-card">
                <div class="card-body d-flex align-items-center justify-content-start">
                    <div class="stat-icon bg-warning text-white me-3">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-content">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Atividades</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $actividades->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Atividades Recentes -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4 animated-card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-week me-2"></i>Atividades da sua Sede
                    </h6>
                    <a href="{{ route('aluno.actividades') }}" class="btn btn-sm btn-outline-primary">Ver Todas</a>
                </div>
                <div class="card-body">
                    @php
                        $atividadesFuturas = $actividades->filter(function($a) {
                            if ($a->data_fim) {
                                return \Carbon\Carbon::parse($a->data_fim)->gte(now());
                            }
                            return \Carbon\Carbon::parse($a->data_inicio)->gte(now());
                        });
                    @endphp
                    @if($atividadesFuturas->count() > 0)
                        <div class="row g-3">
                            @foreach($atividadesFuturas->take(6) as $actividade)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border-0 shadow-sm h-100 animated-card">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-calendar-alt text-white"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h6 class="mb-1">{{ $actividade->nome }}</h6>
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($actividade->data_inicio)->format('d/m/Y') }} - {{ $actividade->horario_inicio }}</small>
                                                </div>
                                            </div>
                                            @if($actividade->descricao)
                                                <p class="mb-2 text-muted small">{{ Str::limit($actividade->descricao, 80) }}</p>
                                            @endif
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-info">{{ $actividade->local ?? 'Local não informado' }}</span>
                                                @if($actividade->data_inicio >= now())
                                                    <span class="badge bg-success">Próxima</span>
                                                @else
                                                    <span class="badge bg-secondary">Concluída</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhuma atividade futura encontrada</h5>
                            <p class="text-muted">Ainda não há atividades futuras cadastradas para sua sede.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.animated-card {
    transition: box-shadow 0.3s, transform 0.3s;
}
.animated-card:hover {
    box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.15)!important;
    transform: translateY(-4px) scale(1.02);
}

.animated-card:hover .stat-icon {
    transform: scale(1.1);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.stat-content {
    flex: 1;
    min-width: 0;
}

.stat-card .card-body {
    padding: 1.5rem;
}
.stat-card .stat-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-right: 1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    flex-shrink: 0;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
.alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    border: 1px solid #bee5eb;
    color: #0c5460;
}
</style>

<script>
// Auto-hide notifications after 10 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 10000);
});
</script>
@endsection 