@extends('admin.layout')

@section('title', 'Dashboard - Painel - Administrativo')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Dashboard</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Alunos</h6>
                    <h3>{{ $totalEstudantes }}</h3>
                    @if(isset($isSecretario) && $isSecretario)
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> {{ $novosAlunosMes }} novos este mês</p>
                    @else
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 12 novos este mês</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Formadores</h6>
                    <h3>{{ $totalProfessores }}</h3>
                    @if(isset($isSecretario) && $isSecretario)
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> {{ $novosFormadoresSemana }} novos na semana passada</p>
                    @else
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 5.2% da semana passada</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    @if(isset($isSecretario) && $isSecretario)
                        <h6 class="text-muted">Total de Cursos</h6>
                        <h3>{{ $totalCursos }}</h3>
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> +{{ $totalCursos }}</p>
                    @else
                        <h6 class="text-muted">Total de Usuários</h6>
                        <h3>{{ $totalUsuarios }}</h3>
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 12.3% do mês passado</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Turmas</h6>
                    <h3>{{ $totalTurmas }}</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 2 novas este mês</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    @if(isset($isSecretario) && $isSecretario)
                        Crescimento de Alunos e Formadores na Sede
                    @else
                        Crescimento do Departamento de Jovens
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <canvas id="churchGrowthChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Distribuição por Recursos</h5>
            </div>
            <div class="card-body">
                <canvas id="ministryDistributionChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Church Growth Chart
    var growthCtx = document.getElementById('churchGrowthChart').getContext('2d');
    var growthChart = new Chart(growthCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
            datasets: [
                {
                    label: 'Alunos',
                    data: @json($alunosPorMes ?? []),
                    backgroundColor: '#198754'
                },
                {
                    label: 'Formadores',
                    data: @json($formadoresPorMes ?? []),
                    backgroundColor: '#0d6efd'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                x: { stacked: false },
                y: { beginAtZero: true }
            }
        }
    });

    // Ministry Distribution Chart
    var ministryCtx = document.getElementById('ministryDistributionChart').getContext('2d');
    var ministryChart = new Chart(ministryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Alunos', 'Professores', '', 'Sub-admin', 'avaliações', 'Documentos'],
            datasets: [{
                data: [25, 20, 18, 15, 12, 10],
                backgroundColor: [
                    '#198754',
                    '#0d6efd',
                    '#ffc107',
                    '#6f42c1',
                    '#fd7e14',
                    '#20c997'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            },
            cutout: '70%'
        }
    });
});
</script>

@endpush