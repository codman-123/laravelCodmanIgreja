@extends('admin.layout')

@section('title', 'Dashboard - Usuário - Usuário')

@section('content')

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">

</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Alunos</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Aluno</a></li>
                <li class="breadcrumb-item active" aria-current="page">Aluno</li>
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
                <option value="name">Nome</option>
            </select>

            <!-- Botão para pesquisa -->
            <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button" id="searchButton">
                <i class="fas fa-search me-1"></i> Pesquisar
            </button>

        </div>

    </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Sobrenome</th>
                            <th scope="col">BI</th>
                            <th scope="col">Nivel Academico</th>
                            <th scope="col">Data de Nascimento</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Sede</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                            {{-- Remover coluna de ações --}}
                            {{-- <th scope="col" class="text-center">Ações</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alunos as $aluno)
                            <tr data-aluno-id="{{ $aluno->id }}">
                                <td>{{ $aluno->id }}</td>
                                <td>{{ $aluno->name }}</td>
                                <td>{{ $aluno->sobrenome }}</td>
                                <td>{{ $aluno->bi }}</td>
                                <td>{{ $aluno->nivel_academico->nome ?? 'N/A' }}</td>
                                <td>{{ $aluno->data_nascimento ? \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') : 'N/A' }}</td>
                                <td>{{ $aluno->telefone }}</td>
                                <td>{{ $aluno->email }}</td>
                                <td>{{ $aluno->sede->nome ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $aluno->status == 'ativo' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $aluno->status == 'ativo' ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>
                                <td class="d-flex justify-content-center align-items-center">
                                    <div class="dropdown action-dropdown">
                                        <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
                                            <li>
                                                <button onclick="" value="" class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalDocumento">
                                                    <i class="fas fa-edit me-2 text-primary"></i> Editar
                                                </button>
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
