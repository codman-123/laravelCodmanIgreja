@extends('admin.layout')

@section('title', 'Dashboard - Turmas')

@section('content')
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.academico.turma.excluir.excluir')
    @include('components.academico.turma.modal_turma')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Turmas</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.turma.index') }}">Turmas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Academico</li>
            </ol>
        </nav>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <!-- Formulário de pesquisa -->
            <form action="{{ route('admin.menu.turma.index') }}" method="GET" class="d-flex align-items-center">
                <input type="text" name="search" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" value="{{ request('search') }}">
                <select name="search_type" class="form-select form-select-sm me-2" id="searchType">
                    <option value="id" {{ request('search_type') == 'id' ? 'selected' : '' }}>ID</option>
                    <option value="nome" {{ request('search_type') == 'name' ? 'selected' : '' }}>Nome</option>
                </select>
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit" id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>
            </form>
        </div>

        <!-- Botão para criar novo Turmas -->
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTurma">
            <i class="fas fa-plus me-1"></i> Nova Turmas
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Professor</th>
                        <th scope="col">Curso</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Capacidade</th>
                        <th scope="col">Horario inicio</th>
                        <th scope="col">Horario fim</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($turmas as $turma)
                        <tr>
                            <td>{{ $turma->id }}</td>
                            <td>{{ $turma->nome }}</td>
                            <td>{{ $turma->professor->nome ?? 'N/A' }} {{ $turma->professor->sobrenome ?? 'N/A' }}</td>
                            <td>{{ $turma->curso->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->capacidade }}</td>
                            <td>{{ $turma->horario_inicio }}</td>
                            <td>{{ $turma->horario_fim }}</td>
                            <td>
                                @switch($turma->status)
                                    @case(0)
                                        Em andamento
                                        @break
                                    @case(1)
                                        Iniciando
                                        @break
                                    @case(2)
                                        Concluída
                                        @break
                                    @default
                                        Desconhecido
                                @endswitch
                            </td>

                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $turma->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $turma->id }}">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.menu.turma.edit', $turma->id) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            @include('components.academico.turma.excluir.botao_excluir', ['turma' => $turma])
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($turmas->isEmpty())
                        <tr>
                            <td colspan="14" class="text-center">Nenhum Turmas encontrado.</td>
                        </tr>
                    @endif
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

    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
</style>
@endpush

