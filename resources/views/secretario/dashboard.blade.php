@extends('secretario.admin-secretario')

@section('title', 'Dashboard - Secretário Provincial')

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

<!-- Province Info Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="card-title">Província</h3>
                        <p class="card-text">Você está monitorando 5 sedes nesta província</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <i class="fas fa-map-marked-alt fa-4x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total de Membros</h6>
                    <h3>5</h3>
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> 5 este mês</p>
                </div>
                <div class="icon-circle bg-success">
                    <i class="fas fa-users text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Sedas Ativas</h6>
                    <h3>5/5</h3>
                    <p class="text-success">
                        <i class="fas fa-check-circle me-1"></i>
                        Todas ativas
                    </p>
                </div>
                <div class="icon-circle bg-primary">
                    <i class="fas fa-church text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Eventos este Mês</h6>
                    <h3>5</h3>
                    <p class="text-warning">
                        <i class="fas fa-calendar-day me-1"></i>
                       5 próximos
                    </p>
                </div>
                <div class="icon-circle bg-warning">
                    <i class="fas fa-calendar-alt text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Crescimento Anual</h6>
                    <h3>4%</h3>
                    <p class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        vs ano passado
                    </p>
                </div>
                <div class="icon-circle bg-info">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8 mb-3">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">Crescimento por Sede (últimos 12 meses)</h5>
            </div>
            <div class="card-body">
                <canvas id="crescimentoSedesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">Distribuição de Membros por Sede</h5>
            </div>
            <div class="card-body">
                <canvas id="distribuicaoSedesChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

@push('dashboard-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dados imaginários para os gráficos

    // Últimos 12 meses
    const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

    // Dados para o gráfico de crescimento
    const sedes = [
        { id: 1, nome: 'Sede Central', membros_count: 120 },
        { id: 2, nome: 'Sede Norte', membros_count: 85 },
        { id: 3, nome: 'Sede Sul', membros_count: 65 },
        { id: 4, nome: 'Sede Leste', membros_count: 45 },
        { id: 5, nome: 'Sede Oeste', membros_count: 30 }
    ];

    // Gerar dados aleatórios para o crescimento mensal
    const crescimentoSedesData = sedes.map(sede => {
        return {
            label: sede.nome,
            data: meses.map(() => Math.floor(Math.random() * 20) + 2),
            borderColor: getColorForSede(sede.id),
            backgroundColor: 'rgba(25, 135, 84, 0.1)',
            tension: 0.3,
            fill: false
        };
    });

    // Função para gerar cores
    function getColorForSede(id) {
        const colors = [
            '#198754', '#0d6efd', '#ffc107', '#6f42c1', '#fd7e14',
            '#20c997', '#dc3545', '#6610f2', '#6c757d', '#0dcaf0'
        ];
        return colors[id % colors.length];
    }

    // Crescimento por Sede Chart
    var crescimentoCtx = document.getElementById('crescimentoSedesChart').getContext('2d');
    var crescimentoChart = new Chart(crescimentoCtx, {
        type: 'line',
        data: {
            labels: meses,
            datasets: crescimentoSedesData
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
                    grid: {
                        drawBorder: false
                    },
                    title: {
                        display: true,
                        text: 'Novos Membros'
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

    // Distribuição por Sede Chart
    var distribuicaoCtx = document.getElementById('distribuicaoSedesChart').getContext('2d');
    var distribuicaoChart = new Chart(distribuicaoCtx, {
        type: 'doughnut',
        data: {
            labels: sedes.map(sede => sede.nome),
            datasets: [{
                data: sedes.map(sede => sede.membros_count),
                backgroundColor: sedes.map(sede => getColorForSede(sede.id)),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.raw || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>
@endpush
@endsection
