@extends('admin.layout')

@section('title', 'Detalhes da Avaliação')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.menu.avaliacao.index') }}">Avaliações</a></li>
<<<<<<< HEAD
                    <li class="breadcrumb-item active" aria-current="page">Detalhes da Avaliação {{ $avaliacao->id }}</li>
=======
                    <li class="breadcrumb-item active" aria-current="page">Detalhes da Avaliação #{{ $avaliacao->id }}</li>
>>>>>>> morgado_prod_v1
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0 text-success">
                        <i class="fas fa-clipboard-check me-2"></i>
<<<<<<< HEAD
                        Detalhes da Avaliação {{ $avaliacao->id }}
=======
                        Detalhes da Avaliação #{{ $avaliacao->id }}
>>>>>>> morgado_prod_v1
                    </h3>
                    <div>
                        <a href="{{ route('admin.menu.avaliacao.edit', $avaliacao->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>
                        <a href="{{ route('admin.menu.avaliacao.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Informações Principais -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informações Principais</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">ID da Avaliação:</td>
                                    <td>{{ $avaliacao->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tipo de Avaliação:</td>
<<<<<<< HEAD
                                    <td>{{ $avaliacao->tipoAvaliacao->nome ?? 'N/A' }}
=======
                                    <td>
                                        <span class="badge bg-info">{{ $avaliacao->tipoAvaliacao->nome ?? 'N/A' }}</span>
>>>>>>> morgado_prod_v1
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Data da Avaliação:</td>
                                    <td>{{ $avaliacao->data_avaliacao ? \Carbon\Carbon::parse($avaliacao->data_avaliacao)->format('d/m/Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        @if($avaliacao->status)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-danger">Inativo</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nota:</td>
                                    <td>
                                        <span class="h4 text-primary fw-bold">{{ $avaliacao->nota->valor ?? 'N/A' }}</span>
<<<<<<< HEAD
=======
                                        <small class="text-muted">/ 10</small>
>>>>>>> morgado_prod_v1
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informações do Aluno e Professor -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Participantes</h5>
                            <table class="table table-borderless">
                                <tr>
<<<<<<< HEAD
                                    <td class="fw-bold">Aluno:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 14px;">
                                                @if($avaliacao->aluno && $avaliacao->aluno->foto_perfil)
                                                    <img src="{{ asset('storage/' . $avaliacao->aluno->foto_perfil) }}" alt="Foto de Perfil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                                @else
                                                    {{ substr($avaliacao->aluno->name ?? 'A', 0, 1) }}{{ substr($avaliacao->aluno->sobrenome ?? '', 0, 1) }}
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $avaliacao->aluno->name ?? 'N/A' }} {{ $avaliacao->aluno->sobrenome ?? '' }}</div>
                                                <small class="text-muted">{{ $avaliacao->aluno->email ?? 'N/A' }}</small>
=======
                                    <td class="fw-bold" style="width: 40%;">Aluno:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle p-2 me-2">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $avaliacao->aluno->name ?? 'N/A' }} {{ $avaliacao->aluno->sobrenome ?? '' }}</div>
                                                <small class="text-muted">ID: {{ $avaliacao->user_id }}</small>
>>>>>>> morgado_prod_v1
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Professor:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
<<<<<<< HEAD
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 14px;">
                                                @if($avaliacao->professor && $avaliacao->professor->foto_perfil)
                                                    <img src="{{ asset('storage/' . $avaliacao->professor->foto_perfil) }}" alt="Foto de Perfil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                                @else
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                @endif
                                            </div>
                                            <div>
                                                @if($avaliacao->professor)
                                                    <div class="fw-bold">{{ $avaliacao->professor->name ?? 'N/A' }} {{ $avaliacao->professor->sobrenome ?? '' }}</div>
                                                    <small class="text-muted">{{ $avaliacao->professor->email ?? 'N/A' }}</small>
                                                @else
                                                    <div class="fw-bold text-muted">Professor não atribuído</div>
                                                    <small class="text-muted">ID: {{ $avaliacao->professor_id ?? 'N/A' }}</small>
                                                @endif
=======
                                            <div class="bg-success text-white rounded-circle p-2 me-2">
                                                <i class="fas fa-chalkboard-teacher"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $avaliacao->professor->name ?? 'N/A' }} {{ $avaliacao->professor->sobrenome ?? '' }}</div>
                                                <small class="text-muted">ID: {{ $avaliacao->professor_id }}</small>
>>>>>>> morgado_prod_v1
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <!-- Informações Acadêmicas -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informações Acadêmicas</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">Turma:</td>
                                    <td>
<<<<<<< HEAD
                                        {{ $avaliacao->turma->nome ?? 'N/A' }}
=======
                                        <span class="badge bg-secondary">{{ $avaliacao->turma->nome ?? 'N/A' }}</span>
>>>>>>> morgado_prod_v1
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Curso:</td>
                                    <td>
                                        @if($avaliacao->curso)
<<<<<<< HEAD
                                        {{ $avaliacao->curso->nome ?? 'N/A' }}                                        @else
=======
                                            <span class="badge bg-warning text-dark">{{ $avaliacao->curso->nome ?? 'N/A' }}</span>
                                        @else
>>>>>>> morgado_prod_v1
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Sede:</td>
                                    <td>
                                        @if($avaliacao->sede)
<<<<<<< HEAD
                                        {{ $avaliacao->sede->nome ?? 'N/A' }}
=======
                                            <span class="badge bg-info">{{ $avaliacao->sede->nome ?? 'N/A' }}</span>
>>>>>>> morgado_prod_v1
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Descrição -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Descrição</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    @if($avaliacao->descricao)
                                        <p class="mb-0">{{ $avaliacao->descricao }}</p>
                                    @else
                                        <p class="mb-0 text-muted fst-italic">Nenhuma descrição fornecida.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Informações do Sistema -->
<<<<<<< HEAD
                    
=======
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">Informações do Sistema</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Criado em: {{ $avaliacao->created_at ? \Carbon\Carbon::parse($avaliacao->created_at)->format('d/m/Y H:i') : 'N/A' }}
                                    </small>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-edit me-1"></i>
                                        Atualizado em: {{ $avaliacao->updated_at ? \Carbon\Carbon::parse($avaliacao->updated_at)->format('d/m/Y H:i') : 'N/A' }}
                                    </small>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        ID da Nota: {{ $avaliacao->nota_id ?? 'N/A' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
>>>>>>> morgado_prod_v1
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-borderless td {
        border: none;
        padding: 0.5rem 0;
    }

    .badge {
        font-size: 0.875rem;
    }

    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }
</style>
@endpush
