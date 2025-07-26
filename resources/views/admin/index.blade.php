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
                        <p class="text-success"><i class="fas fa-arrow-up me-1"></i> {{ $totalTurmasDoMesActual }} novas Turmas este mês</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-8 mb-3">
            <div class="card">
                <div class="card-body">

                        <strong>
                           <h2>
                            Gráficos que oferecem</h2><p> Uma visão clara e dinâmica do desempenho e crescimento <br> da sua organização através de
                            gráficos interativos. </p>
                        </strong>

                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Actividades do Ano</h5>
                </div>
                <div class="card-body">
                    <canvas id="ministryDistributionChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- New Charts Row -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Novos Alunos por Mês</h5>
                </div>
                <div class="card-body">
                    <canvas id="newStudentsChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Novos Formadores por Mês</h5>
                </div>
                <div class="card-body">
                    <canvas id="newTeachersChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Debug: Log data to ensure it's available
            console.log('Alunos por Mês:', @json($alunosPorMes ?? []));
            console.log('Formadores por Mês:', @json($formadoresPorMes ?? []));
            console.log('Actividades por Mês:', @json($actividadesPorMes ?? []));

            // Church Growth Chart (Simplified to single-dataset line chart)
            try {
                var growthCtx = document.getElementById('churchGrowthChart').getContext('2d');
                if (!growthCtx) throw new Error('Church Growth Chart canvas not found');
                var growthChart = new Chart(growthCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                        datasets: [{
                            label: 'Alunos',
                            data: @json($alunosPorMes ?? []),
                            borderColor: '#198754',
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
                console.log('Church Growth Chart initialized');
            } catch (error) {
                console.error('Error initializing Church Growth Chart:', error);
            }

            // Ministry Distribution Chart
            try {
                var ministryCtx = document.getElementById('ministryDistributionChart').getContext('2d');
                if (!ministryCtx) throw new Error('Ministry Distribution Chart canvas not found');
                var ministryChart = new Chart(ministryCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                        datasets: [{
                            label: 'Número de Actividades por Mês',
                            data: @json($actividadesPorMes ?? []),
                            backgroundColor: [
                                '#198754', '#0d6efd', '#dc3545', '#ffc107', '#6f42c1',
                                '#fd7e14', '#20c997', '#6610f2', '#d63384', '#17a2b8',
                                '#f8f9fa', '#343a40'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        cutout: '70%'
                    }
                });
                console.log('Ministry Distribution Chart initialized');
            } catch (error) {
                console.error('Error initializing Ministry Distribution Chart:', error);
            }

            // New Students Chart
            try {
                var studentsCtx = document.getElementById('newStudentsChart').getContext('2d');
                if (!studentsCtx) throw new Error('New Students Chart canvas not found');
                var studentsChart = new Chart(studentsCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                        datasets: [{
                            label: 'Novos Alunos',
                            data: @json($alunosPorMes ?? []),
                            borderColor: '#198754',
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
                console.log('New Students Chart initialized');
            } catch (error) {
                console.error('Error initializing New Students Chart:', error);
            }

            // New Teachers Chart
            try {
                var teachersCtx = document.getElementById('newTeachersChart').getContext('2d');
                if (!teachersCtx) throw new Error('New Teachers Chart canvas not found');
                var teachersChart = new Chart(teachersCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                        datasets: [{
                            label: 'Novos Formadores',
                            data: @json($formadoresPorMes ?? []),
                            borderColor: '#0d6efd',
                            fill: false,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
                console.log('New Teachers Chart initialized');
            } catch (error) {
                console.error('Error initializing New Teachers Chart:', error);
            }
        });
    </script>
@endpush
