@extends('professores.admin-professor')

@section('title', 'Dashboard - Painel do Professor')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Dashboard do Professor</h2>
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
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Turmas Ativas</h6>
                    <h3>3</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 10% este semestre</p>
                </div>
                <div class="icon-circle bg-success">
                    <i class="fas fa-users text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Alunos</h6>
                    <h3>42</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 5 novos</p>
                </div>
                <div class="icon-circle bg-primary">
                    <i class="fas fa-user-graduate text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Avaliações Pendentes</h6>
                    <h3>7</h3>
                    <p class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        15%
                    </p>
                </div>
                <div class="icon-circle bg-warning">
                    <i class="fas fa-clipboard-check text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Frequência Média</h6>
                    <h3>87%</h3>
                    <p class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        5%
                    </p>
                </div>
                <div class="icon-circle bg-info">
                    <i class="fas fa-clipboard-list text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Desempenho das Turmas</h5>
            </div>
            <div class="card-body">
                <canvas id="turmasPerformanceChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Distribuição de Notas</h5>
            </div>
            <div class="card-body">
                <canvas id="notasDistributionChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dados fictícios para os gráficos
    const turmasData = {
        labels: ['Turma A', 'Turma B', 'Turma C'],
        notas: [14, 12, 16],
        frequencia: [85, 78, 92]
    };

    const notasData = [5, 10, 15, 20];

    // Turmas Performance Chart
    const turmasCtx = document.getElementById('turmasPerformanceChart');
    if (turmasCtx) {
        new Chart(turmasCtx, {
            type: 'bar',
            data: {
                labels: turmasData.labels,
                datasets: [{
                    label: 'Média de Notas',
                    data: turmasData.notas,
                    backgroundColor: 'rgba(25, 135, 84, 0.7)',
                    borderColor: '#198754',
                    borderWidth: 1
                }, {
                    label: 'Frequência Média',
                    data: turmasData.frequencia,
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: '#0d6efd',
                    borderWidth: 1,
                    type: 'line',
                    yAxisID: 'y1'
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
                        beginAtZero: true,
                        max: 20,
                        title: {
                            display: true,
                            text: 'Nota Média'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        max: 100,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Frequência (%)'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    }

    // Notas Distribution Chart
    const notasCtx = document.getElementById('notasDistributionChart');
    if (notasCtx) {
        new Chart(notasCtx, {
            type: 'doughnut',
            data: {
                labels: ['0-5', '5-10', '10-15', '15-20'],
                datasets: [{
                    data: notasData,
                    backgroundColor: [
                        '#dc3545',
                        '#fd7e14',
                        '#ffc107',
                        '#198754'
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
                    labels: {
                        padding: 20
                    }
                },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }
});
</script>
@endpush
