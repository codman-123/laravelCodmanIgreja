@extends('users.aluno.layout_aluno')

@section('title', 'Minhas Avaliações - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Minhas Avaliações</h1>
            <p class="text-muted">Avaliações da sua turma</p>
        </div>
    </div>

    @if($matricula)
        <!-- Informações da Turma -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Turma:</strong> {{ $matricula->turma->nome }}
                    </div>
                    <div class="col-md-3">
                        <strong>Total de Avaliações:</strong> {{ $avaliacoes->count() }}
                    </div>
                    <div class="col-md-3">
                        <strong>Próxima Avaliação:</strong> 
                        @php
                            $proximaAvaliacao = $avaliacoes->where('data', '>=', now())->sortBy('data')->first();
                        @endphp
                        {{ $proximaAvaliacao ? \Carbon\Carbon::parse($proximaAvaliacao->data)->format('d/m/Y') : 'Nenhuma' }}
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Lista de Avaliações -->
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Avaliações da Turma</h6>
            </div>
            <div class="card-body">
                @if($avaliacoes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Descrição</th>
                                    <th>Disciplina</th>
                                    <th>Tipo</th>
                                    <th>Nota</th>
                                    <th>Data</th>
                                    <th>Hora</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($avaliacoes as $index => $avaliacao)
                                    <tr>
                                        <td>{{ $avaliacao->id }}</td>
                                        <td>{{ $avaliacao->descricao }}</td>
                                        <td>{{ $avaliacao->turma->submodulo->nome ?? 'N/A' }}</td>
                                        <td>{{ $avaliacao->tipoAvaliacao->nome ?? 'N/A' }}</td>
                                        <td>
                                            @if($avaliacao->nota)
                                                <span class="fw-bold">{{ $avaliacao->nota->valor }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($avaliacao->data)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($avaliacao->hora)->format('H:i') }}</td>
                                        <td>
                                            @php
                                                $dataAvaliacao = \Carbon\Carbon::parse($avaliacao->data . ' ' . $avaliacao->hora);
                                                $agora = now();
                                            @endphp
                                            @if($dataAvaliacao->isPast())
                                                <span class="badge bg-secondary">Concluída</span>
                                            @elseif($dataAvaliacao->diffInDays($agora) <= 7)
                                                <span class="badge bg-warning">Próxima</span>
                                            @else
                                                <span class="badge bg-info">Agendada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma avaliação encontrada</h5>
                        <p class="text-muted">Ainda não há avaliações cadastradas para esta turma.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Próximas Avaliações -->
        @php
            $proximasAvaliacoes = $avaliacoes->where('data', '>=', now())->sortBy('data')->take(3);
        @endphp
        @if($proximasAvaliacoes->count() > 0)
            <div class="card shadow-sm mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Próximas Avaliações</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($proximasAvaliacoes as $avaliacao)
                            <div class="col-md-4 mb-3">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $avaliacao->titulo }}</h6>
                                        <p class="card-text">
                                            <strong>Disciplina:</strong> {{ $avaliacao->turma->submodulo->nome ?? 'N/A' }}<br>
                                            <strong>Data:</strong> {{ \Carbon\Carbon::parse($avaliacao->data)->format('d/m/Y') }}<br>
                                            <strong>Hora:</strong> {{ \Carbon\Carbon::parse($avaliacao->hora)->format('H:i') }}
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($avaliacao->data . ' ' . $avaliacao->hora)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-warning">Você não está matriculado</h5>
                <p class="text-muted">Para ver suas avaliações, você precisa estar matriculado em uma turma.</p>
                <a href="{{ route('aluno.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.text-gray-800 {
    color: #5a5c69 !important;
}
</style>
@endsection 