@extends('admin.layout')

@section('title', 'Dashboard - Avaliações')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Avaliações</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Avaliações</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avaliações</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <!-- Campo de pesquisa -->
            <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput">

            <!-- Seletor de tipo de pesquisa -->
            <select class="form-select form-select-sm me-2" id="searchType">
                <option value="id">ID</option>
                <option value="aluno">Aluno</option>
                <option value="turma">Turma</option>
                <option value="disciplina">Disciplina</option>
                <option value="tipo">Tipo de Avaliação</option>
            </select>

            <!-- Botão para pesquisa -->
            <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button" id="searchButton">
                <i class="fas fa-search me-1"></i> Pesquisar
            </button>
        </div>

        <a href="{{ route('admin.menu.avaliacao.create') }}" class="btn btn-success btn-sm">
            <i class="fas fa-plus me-1"></i> Adicionar +
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Aluno</th>
                        <th scope="col">Turma</th>
                        <th scope="col">Disciplina</th>
                        <th scope="col">Tipo de Avaliação</th>
                        <th scope="col">Nota</th>
                        <th scope="col">Data</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($avaliacoes as $avaliacao)
                        <tr style="cursor: pointer;" onclick="window.location.href='{{ route('admin.menu.avaliacao.show', $avaliacao->id) }}'">
                            <td>{{ $avaliacao->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px;">
<<<<<<< HEAD
                                        @if($avaliacao->aluno && $avaliacao->aluno->foto_perfil)
                                            <img src="{{ asset('storage/' . $avaliacao->aluno->foto_perfil) }}" alt="Foto de Perfil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                        @else
                                            {{ substr($avaliacao->aluno->name ?? 'A', 0, 1) }}{{ substr($avaliacao->aluno->sobrenome ?? '', 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $avaliacao->aluno->name ?? 'N/A' }} {{ $avaliacao->aluno->sobrenome ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $avaliacao->turma->nome ?? 'N/A' }}</td>
                            <td>
                                @if($avaliacao->turma && $avaliacao->turma->submodulo)
                                    {{ $avaliacao->turma->submodulo->nome }}
=======
                                        {{ substr($avaliacao->aluno->name ?? 'A', 0, 1) }}{{ substr($avaliacao->aluno->sobrenome ?? '', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $avaliacao->aluno->name ?? 'N/A' }} {{ $avaliacao->aluno->sobrenome ?? '' }}</div>
                                        <small class="text-muted">{{ $avaliacao->aluno->email ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $avaliacao->turma->nome ?? 'N/A' }}</span>
                            </td>
                            <td>
                                @if($avaliacao->turma && $avaliacao->turma->submodulo)
                                    <span class="badge disciplina-badge">{{ $avaliacao->turma->submodulo->nome }}</span>
>>>>>>> morgado_prod_v1
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
<<<<<<< HEAD
                            <td>{{ $avaliacao->tipoAvaliacao->nome ?? 'N/A' }}</td>
=======
                            <td>
                                <span class="badge bg-warning text-dark">{{ $avaliacao->tipoAvaliacao->nome ?? 'N/A' }}</span>
                            </td>
>>>>>>> morgado_prod_v1
                            <td>
                                @if($avaliacao->nota)
                                    <span class="nota-valor {{ $avaliacao->nota->valor >= 10 ? 'text-success' : 'text-danger' }}">
                                        {{ $avaliacao->nota->valor }}
                                    </span>
<<<<<<< HEAD
=======
                                    <small class="text-muted">/ 20</small>
>>>>>>> morgado_prod_v1
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{ $avaliacao->data_avaliacao ? \Carbon\Carbon::parse($avaliacao->data_avaliacao)->format('d/m/Y') : 'N/A' }}</td>
                            <td class="text-center">
                                <div class="dropdown action-dropdown" onclick="event.stopPropagation();">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $avaliacao->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $avaliacao->id }}">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.menu.avaliacao.show', $avaliacao->id) }}">
                                                <i class="fas fa-eye me-2 text-info"></i> Ver Detalhes
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.menu.avaliacao.edit', $avaliacao->id) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            @include('components.avaliacoes.excluir.botao_excluir', ['avaliacao' => $avaliacao])
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .action-dropdown .dropdown-menu {
        min-width: 120px;
    }

    .action-dropdown .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: all 0.3s ease;
    }

    .action-dropdown .btn-icon:hover {
        background-color: #e9ecef;
    }

    .action-dropdown .dropdown-item {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    .table th {
        font-weight: 600;
        color: #495057;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .text-truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }

    .table td {
        vertical-align: middle;
    }

    .nota-valor {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .nota-valor.text-success {
        color: #198754 !important;
    }

    .nota-valor.text-danger {
        color: #dc3545 !important;
    }

    .aluno-info {
        min-width: 200px;
    }

    .disciplina-badge {
        background-color: #17a2b8 !important;
        color: white !important;
    }
</style>
@endpush

@if(session('success_alert'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso',
                text: @json(session('success_alert')),
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
@endif
@if(session('error_alert'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: @json(session('error_alert')),
            });
        });
    </script>
@endif
