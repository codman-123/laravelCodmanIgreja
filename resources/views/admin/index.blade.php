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
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 12 novos este mês</p>
                </div>
                
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Professores</h6>
                    <h3>{{ $totalProfessores }}</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 5.2% da semana passada</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Usuários</h6>
                    <h3>{{ $totalUsuarios }}</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 12.3% do mês passado</p>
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
                <h5 class="card-title">Crescimento do Departamento de Jovens</h5>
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
        type: 'line',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
            datasets: [{
                label: 'Membros',
                data: [1050, 1080, 1100, 1120, 1140, 1160, 1180, 1200, 1220, 1230, 1240, 1248],
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                borderColor: '#198754',
                borderWidth: 2,
                tension: 0.3,
                pointBackgroundColor: '#198754'
            }, {
                label: 'Visitantes',
                data: [250, 280, 300, 320, 340, 360, 380, 400, 420, 430, 440, 450],
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderColor: '#0d6efd',
                borderWidth: 2,
                tension: 0.3,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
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