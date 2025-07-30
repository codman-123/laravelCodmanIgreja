@extends('users.layout')
@section('title', 'Detalhes do Curso')

@section('conteudo')
<div class="container-fluid pb-5">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card h-100 border-success">
                <!-- Cabeçalho com imagem do curso -->
                <div class="card-header p-0 border-0" style="height: 250px; overflow: hidden;">
                    @if($curso->capa && file_exists(public_path('storage/' . $curso->capa)))
                        <img src="{{ asset('storage/' . $curso->capa) }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="{{ $curso->nome }}">
                    @else
                        <img src="{{ asset('img/placeholder.jpg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Imagem padrão">
                    @endif
                    <div class="position-absolute top-0 start-0 bg-success text-white px-3 py-2">
                        <h3 class="mb-0">{{ $curso->nome }}</h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Descrição do curso -->
                            <h5 class="fw-bold text-success mb-3">Sobre o Curso</h5>
                            <p class="mb-4">{{ $curso->descricao }}</p>

                            <!-- Módulos e Submódulos -->
                            @if($curso->modulos->count() > 0)
                                <h5 class="fw-bold text-success mb-3">Conteúdo Programático</h5>
                                <div class="accordion" id="modulosAccordion">
                                    @foreach($curso->modulos as $modulo)
                                        <div class="accordion-item border-success mb-2">
                                            <h2 class="accordion-header" id="heading{{ $modulo->id }}">
                                                <button class="accordion-button bg-success bg-opacity-10 text-success" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $modulo->id }}" aria-expanded="true" aria-controls="collapse{{ $modulo->id }}">
                                                    <i class="fas fa-bookmark me-2"></i> {{ $modulo->nome }}
                                                </button>
                                            </h2>
                                            <div id="collapse{{ $modulo->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $modulo->id }}" data-bs-parent="#modulosAccordion">
                                                <div class="accordion-body">
                                                    @if($modulo->submodulos->count() > 0)
                                                        <ul class="list-group list-group-flush">
                                                            @foreach($modulo->submodulos as $submodulo)
                                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <span><i class="fas fa-check-circle text-success me-2"></i> {{ $submodulo->nome }}</span>
                                                                    <span class="badge bg-success rounded-pill">{{ $submodulo->duracao }}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-muted">Nenhum submódulo cadastrado.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    Nenhum módulo cadastrado para este curso.
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Informações do curso -->
                            <div class="card border-success mb-4">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informações</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-3">
                                            <h6 class="fw-bold text-success"><i class="fas fa-clock me-2"></i> Duração</h6>
                                            <p>{{ $curso->duracao }}</p>
                                        </li>
                                        <li class="mb-3">
                                            <h6 class="fw-bold text-success"><i class="fas fa-calendar-alt me-2"></i> Horário</h6>
                                            <p>
                                                {{ date('H:i', strtotime($curso->horario_inicio)) }} às
                                                {{ date('H:i', strtotime($curso->horario_fim)) }}
                                            </p>
                                        </li>
                                        <li class="mb-3">
                                            <h6 class="fw-bold text-success"><i class="fas fa-map-marker-alt me-2"></i> Local</h6>
                                            <p>{{ $curso->sede->nome ?? 'Não especificado' }}</p>
                                        </li>
                                        <li>
                                            <h6 class="fw-bold text-success"><i class="fas fa-tag me-2"></i> Status</h6>
                                            <span class="badge
                                                @if($curso->status == 'Ativo') bg-success
                                                @elseif($curso->status == 'Cancelado') bg-danger
                                                @elseif($curso->status == 'Concluído') bg-secondary
                                                @else bg-warning @endif">
                                                {{ $curso->status }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Turmas disponíveis -->
                            @if($curso->turmas->count() > 0)
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Turmas Disponíveis</h5>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            @foreach($curso->turmas as $turma)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $turma->nome }}
                                                    <span class="badge bg-success rounded-pill">{{ $turma->vagas_disponiveis }} vagas</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Metadados e ações -->
                    <div class="activity-meta mt-4">
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            Início: {{ date('d/m/Y', strtotime($curso->data_inicio)) }}
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-stopwatch me-1"></i>
                            Carga horária: {{ $curso->duracao }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('homeUser.cursos') }}" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-1"></i> Voltar
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
