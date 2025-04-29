@extends('admin.layout')

@section('title', 'Dashboard - Acadêmico - Disciplina')

@section('content')

<div class="container-fluid mt-4 mb-4">
    @include('components.academico.disciplina.excluir.excluir')
    @include('components.academico.disciplina.modal_disciplina')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Acadêmico</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Disciplina</a></li>
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card w-100">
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
        
        @include('components.academico.disciplina.botao_disciplina')
    </div>

    <div class="card-body">
        <div class="table-responsive w-100">
            <table class="table table-hover w-100">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Horário</th>
                        <th scope="col">Professor</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>João</td>
                        <td>Curso de Matemática Avançada</td>
                        <td>08:00</td>
                        <td>Keith</td>
                        <td><span class="badge bg-success">Ativo</span></td>
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#"><i class="fas fa-edit me-2 text-primary"></i> Editar</a>
                                    </li>
                                    <li>
                                        @include('components.academico.disciplina.excluir.botao_excluir')
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Ana</td>
                        <td>Curso de Física Geral</td>
                        <td>10:00</td>
                        <td>Esmael</td>
                        <td><span class="badge bg-success">Ativo</span></td>
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#"><i class="fas fa-edit me-2 text-primary"></i> Editar</a>
                                    </li>
                                    <li>
                                        @include('components.academico.disciplina.excluir.botao_excluir')
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <!-- Adicione mais linhas conforme necessário -->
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
