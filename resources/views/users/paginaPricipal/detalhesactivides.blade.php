@extends('users.layout')
@section('title', 'Detalhes da Atividade')

@section('conteudo')
<div class="container-fluid pb-5">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card h-100 border-primary">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $actividade->nome }}</h5>
                    <span class="badge bg-light text-primary">{{ $actividade->status }}</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="fw-bold text-primary">Descrição da Atividade</h6>
                            <p class="mb-4">{{ $actividade->descricao }}</p>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-primary"><i class="fas fa-calendar-day me-2"></i>Data</h6>
                                    <p>
                                        De {{ date('d/m/Y', strtotime($actividade->data_inicio)) }}
                                        @if($actividade->data_fim)
                                            até {{ date('d/m/Y', strtotime($actividade->data_fim)) }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-primary"><i class="fas fa-clock me-2"></i>Horário</h6>
                                    <p>
                                        {{ date('H:i', strtotime($actividade->horario_inicio)) }}
                                        às {{ date('H:i', strtotime($actividade->horario_fim)) }}
                                    </p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold text-primary"><i class="fas fa-map-marker-alt me-2"></i>Localização</h6>
                                <p>{{ $actividade->local }}</p>
                                <!-- Você pode adicionar um mapa aqui se tiver coordenadas -->
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <h6 class="fw-bold text-primary border-bottom pb-2">Informações Adicionais</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-church me-2 text-primary"></i>
                                        <strong>Sede:</strong> {{ $actividade->sede->nome ?? 'Não especificado' }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-users me-2 text-primary"></i>
                                        <strong>Público-alvo:</strong> Jovens e comunidade
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-clipboard-check me-2 text-primary"></i>
                                        <strong>Status:</strong>
                                        <span class="badge
                                            @if($actividade->status == 'Ativo') bg-success
                                            @elseif($actividade->status == 'Cancelado') bg-danger
                                            @elseif($actividade->status == 'Concluído') bg-secondary
                                            @else bg-primary @endif">
                                            {{ $actividade->status }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="activity-meta mt-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary me-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ \Carbon\Carbon::parse($actividade->data_inicio)->diffForHumans() }}
                        </span>
                        <span class="badge bg-primary bg-opacity-10 text-primary me-2">
                            <i class="fas fa-stopwatch me-1"></i>
                            Duração: {{ \Carbon\Carbon::parse($actividade->horario_inicio)
                                ->diff(\Carbon\Carbon::parse($actividade->horario_fim))
                                ->format('%Hh%Imin') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('homeUser.actividades') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> Voltar
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
