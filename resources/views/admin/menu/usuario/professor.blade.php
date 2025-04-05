@extends('admin.layout')

@section('title', 'Dashboard - Usuário - Professor')

@section('content')

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.usuario.professor.modal_professor')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Professor</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Professor</a></li>
                <li class="breadcrumb-item active" aria-current="page">Professor</li>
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
        
        @include('components.usuario.professor.botao_professor')
        
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome Completo</th>
                        <th scope="col">BI</th>
                        <th scope="col">Data_Nascimento</th>
                        <th scope="col">Endereço</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Senha</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Nível_Acesso</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dados fixos -->
                    <tr>
                        <td scope="col">1</td>
                        <td scope="col">Nome</td>
                        <td scope="col">BI</td>
                        <td scope="col">Data_Nascimento</td>
                        <td scope="col">Endereço</td>
                        <td scope="col">Telefone</td>
                        <td scope="col">Email</td>
                        <td scope="col">Tipo</td>
                        <td scope="col">Senda</td>
                        <td scope="col">Sede</td>
                        <td scope="col">nivel_acesso</td>
                        <td>
                            <span class="badge bg-success">Ativo</span>
                        </td>
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal1">
                                            <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Modal de Confirmação de Exclusão -->
                            <div class="modal fade" id="deleteModal1" tabindex="-1" aria-labelledby="deleteModalLabel1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel1">Confirmar Exclusão</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Tem certeza que deseja excluir o item <strong>João</strong>?</p>
                                            <p class="text-danger"><small>Esta ação não pode ser desfeita.</small></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="button" class="btn btn-danger">Excluir</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td scope="col">2</td>
                        <td scope="col">Nome</td>
                        <td scope="col">BI</td>
                        <td scope="col">Data_Nascimento</td>
                        <td scope="col">Endereço</td>
                        <td scope="col">Telefone</td>
                        <td scope="col">Email</td>
                        <td scope="col">Tipo</td>
                        <td scope="col">Senda</td>
                        <td scope="col">Sede</td>
                        <td scope="col">nivel_acesso</td>
                        <td>
                            <span class="badge bg-success">Ativo</span>
                        </td>
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal2">
                                            <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Modal de Confirmação de Exclusão -->
                            <div class="modal fade" id="deleteModal2" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel2">Confirmar Exclusão</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Tem certeza que deseja excluir o item <strong>Ana</strong>?</p>
                                            <p class="text-danger"><small>Esta ação não pode ser desfeita.</small></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="button" class="btn btn-danger">Excluir</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <!-- Adicione mais dados fixos conforme necessário -->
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
