@extends('users.perfil')
@section('title', 'Cursos')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-success">Meus Cursos Religiosos</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-success">Todos</button>
                        <button type="button" class="btn btn-sm btn-outline-success">Em Andamento</button>
                        <button type="button" class="btn btn-sm btn-outline-success">Concluídos</button>
                    </div>
                </div>
            </div>

            <!-- Cursos Inscritos -->
            <div class="row">
                <!-- Curso 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Formação Bíblica</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-bible fa-3x text-success mb-2"></i>
                                <p class="text-muted">Estudo aprofundado das Sagradas Escrituras</p>
                            </div>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Progresso
                                    <span class="badge bg-success rounded-pill">65%</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Início
                                    <span>15/03/2024</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Término previsto
                                    <span>15/09/2024</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-outline-success">Continuar Curso</a>
                                <a href="{{ route('painelUser.DashUserDetalhesCurso') }}" class="btn btn-link text-success">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Curso 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Liturgia e Sacramentos</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-church fa-3x text-success mb-2"></i>
                                <p class="text-muted">Compreendendo a celebração da fé</p>
                            </div>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Progresso
                                    <span class="badge bg-success rounded-pill">30%</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Início
                                    <span>01/04/2024</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Término previsto
                                    <span>01/10/2024</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-outline-success">Continuar Curso</a>
                                <a href="{{ route('painelUser.DashUserDetalhesCurso') }}" class="btn btn-link text-success">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Curso 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Doutrina Social da Igreja</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-hands-helping fa-3x text-success mb-2"></i>
                                <p class="text-muted">Fé em ação na sociedade</p>
                            </div>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Progresso
                                    <span class="badge bg-success rounded-pill">15%</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Início
                                    <span>10/05/2024</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Término previsto
                                    <span>10/11/2024</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-outline-success">Continuar Curso</a>
                                <a href="{{ route('painelUser.DashUserDetalhesCurso') }}" class="btn btn-link text-success">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Curso Concluído -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Introdução à Teologia</h5>
                            <span class="badge bg-success">Concluído</span>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-pray fa-3x text-success mb-2"></i>
                                <p class="text-muted">Fundamentos da reflexão sobre a fé</p>
                            </div>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Progresso
                                    <span class="badge bg-success rounded-pill">100%</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Conclusão
                                    <span>20/02/2024</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Nota final
                                    <span class="badge bg-success">9.5</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-success">Emitir Certificado</a>
                                <a href="{{ route('painelUser.DashUserDetalhesCurso') }}" class="btn btn-link text-success">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection