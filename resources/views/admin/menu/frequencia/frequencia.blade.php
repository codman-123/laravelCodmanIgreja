@extends('admin.layout')

@section('title', 'Dashboard - Avaliações')

@section('content')

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.fequencia.excluir.excluir')
    @include('components.fequencia.modal_fequencia')
</div>


<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Presença</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.frequencia.index') }}">Presença</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avaliações</li>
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
            <form action="{{ route('admin.menu.frequencia.index') }}" method="GET" class="d-flex align-items-center">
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

        <!-- Botão para criar novo Frequencia -->
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalfrequencia">
            <i class="fas fa-plus me-1"></i> Nova Presença
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Aluno</th>
                        <th scope="col">Turma</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Dia de aula</th>
                        <th scope="col">Hora entrada</th>
                        <th scope="col">Hora Saida</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($frequencias as $frequencia)
                        <tr>
                            <td>{{ $frequencia->id }}</td>
                            <td>{{ $frequencia->aluno->name ?? 'N/A' }} {{ $frequencia->aluno->sobrenome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->turma->nome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->data}}</td>
                            <td>{{ $frequencia->hora_entrada }}</td>
                            <td>{{ $frequencia->hora_saida }}</td>
                            <td>
                                @switch($frequencia->status)
                                    @case(0)
                                        Presente
                                        @break
                                    @case(1)
                                        Ausente
                                        @break
                                    @case(2)
                                        Justificado
                                        @break
                                    @default
                                        Desconhecido
                                @endswitch
                            </td>

                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $frequencia->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $frequencia->id }}">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.menu.frequencia.edit', $frequencia->id) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            @include('components.fequencia.excluir.botao_excluir', ['frequencia' => $frequencias])
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($frequencias->isEmpty())
                        <tr>
                            <td colspan="14" class="text-center">Nenhum Frequencia encontrado.</td>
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

