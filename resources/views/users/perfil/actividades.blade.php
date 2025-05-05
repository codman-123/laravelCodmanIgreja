@extends('users.perfil')
@section('title', 'ActividadesPerfil')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Activities Grid -->
            <div class="row">
                <!-- Activity 1 - Missa -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Missa Dominical</h5>
                            <span class="badge bg-light text-success">Recorrente</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-church fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Paróquia Nossa Senhora Aparecida</h6>
                                    <small class="text-muted">Todo domingo às 09:00</small>
                                </div>
                            </div>
                            <p class="card-text">Participação na missa dominical com a comunidade paroquial.</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-users me-1"></i> Comunidade
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 1h
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity 2 - Grupo de Jovens -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Grupo de Jovens</h5>
                            <span class="badge bg-light text-success">Semanal</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-hands-praying fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Sala de Encontros</h6>
                                    <small class="text-muted">Toda quinta às 19:30</small>
                                </div>
                            </div>
                            <p class="card-text">Encontro semanal do grupo de jovens para formação e partilha.</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-user-friends me-1"></i> Jovens
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 2h
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity 3 - Retiro -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Retiro Espiritual</h5>
                            <span class="badge bg-light text-warning">Próximo</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-mountain fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Casa de Retiros</h6>
                                    <small class="text-muted">15-17/11/2024</small>
                                </div>
                            </div>
                            <p class="card-text">Retiro anual de aprofundamento espiritual com tema "Cristo em nossa vida".</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-star me-1"></i> Prioridade
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 48h
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-info-circle me-1"></i> Detalhes
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Inscrever-se
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity 4 - Visita Pastoral -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Visita Pastoral</h5>
                            <span class="badge bg-light text-primary">Agendada</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-home-heart fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Família Silva</h6>
                                    <small class="text-muted">20/10/2024 às 15:00</small>
                                </div>
                            </div>
                            <p class="card-text">Visita pastoral à família Silva para oração e aconselhamento.</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-hand-holding-heart me-1"></i> Pastoral
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 1h30
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-edit me-1"></i> Reagendar
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity 5 - Ação Social -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Distribuição de Alimentos</h5>
                            <span class="badge bg-light text-info">Comunitária</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-hands-helping fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Centro Comunitário</h6>
                                    <small class="text-muted">05/11/2024 às 08:00</small>
                                </div>
                            </div>
                            <p class="card-text">Participação na ação social de distribuição de cestas básicas.</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-heart me-1"></i> Caridade
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 4h
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-users me-1"></i> Voluntários
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Participar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity 6 - Formação -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Curso de Liturgia</h5>
                            <span class="badge bg-light text-secondary">Concluído</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-book-bible fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">Sala de Formação</h6>
                                    <small class="text-muted">Concluído em 15/09/2024</small>
                                </div>
                            </div>
                            <p class="card-text">Curso de formação litúrgica para ministros extraordinários.</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-award me-1"></i> Certificado
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> 20h
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-eye me-1"></i> Ver Detalhes
                                </button>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-certificate me-1"></i> Certificado
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Anterior</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Próxima</a>
                    </li>
                </ul>
            </nav>
        </main>
    </div>
</div>
@endsection