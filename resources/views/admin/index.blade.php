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
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> {{$totalEstudantesDoMesActual}} novos este mês</p>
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
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i>{{$totalUsuariosDoMesActual}}  Novos usuários neste Mês</p>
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
                    <p class="text-success"><i class="fas fa-arrow-up me-1"></i> {{$totalTurmasDoMesActual}}  novas Turmas este mês</p>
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
                <h5 class="card-title">Crescimento de usuários ao Longo do Ano </h5>
            </div>
            <div class="card-body">
                <canvas id="churchGrowthChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Actividades Do Ano </h5>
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
    const usuariosPorMeses = @json($usuariosPorMeses);
    const actividadesPorMeses = @json($actividadesPorMeses);
    
    let usuarios = [];
    for (let index = 0; index < usuariosPorMeses.length; index++) {
        usuarios[index] = usuariosPorMeses[index].total;
    }

    let actividades = [];
    for (let index = 0; index < actividadesPorMeses.length; index++) {
        actividades[index] = actividadesPorMeses[index].total;
    }
    let growthCtx = document.getElementById('churchGrowthChart').getContext('2d');
    let growthChart = new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Membros',
                data: [],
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
           
        }
    });

    // Ministry Distribution Chart
    var ministryCtx = document.getElementById('ministryDistributionChart').getContext('2d');
    var ministryChart = new Chart(ministryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
            datasets: [{
                label: "Número de Actividades Por Mês",
                data: actividades,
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