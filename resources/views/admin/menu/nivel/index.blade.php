@extends('admin.layout')

@section('title', 'Dashboard - Nível de Acesso')

@section('content')
    @include('components.usuario.nivel.atualizar_nivel')
    @include('components.usuario.nivel.modal_nivel')
    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal2" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel2">Confirmar Exclusão</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Tem certeza que deseja excluir o item <strong id="itemName">?</strong>?</p>
                        <p class="text-danger"><small>Esta ação não pode be desfeita.</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-danger" id="confirmDelete">Excluir</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-success fw-bold">Nível</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Nível</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nível</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput">
                <select class="form-select form-select-sm me-2" id="searchType">
                    <option value="id">ID</option>
                    <option value="name">Nome</option>
                </select>
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button" id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>
            </div>
            @include('components.usuario.nivel.botao_nivel')
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome do Nível</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($niveis as $nivel)
                        <tr>
                            <td scope="col">{{ $nivel->id }}</td>
                            <td scope="col">{{ $nivel->nome }}</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $nivel->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $nivel->id }}">
                                        <li>
                                            <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#updateModal" 
                                                    data-nivel-id="{{ $nivel->id }}" data-nivel-nome="{{ $nivel->nome }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li>
                                        <li>
                                            @include('components.usuario.nivel.excluir.botao_nivel', ['nivel' => $nivel])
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
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Delete modal logic
        document.querySelectorAll('[data-bs-target="#deleteModal2"]').forEach(button => {
            button.addEventListener('click', function () {
                const formId = this.getAttribute('data-form-id');
                const itemName = this.getAttribute('data-item-name');
                
                console.log('Dropdown Excluir clicked. Form ID:', formId, 'Item Name:', itemName);
                
                document.getElementById('itemName').textContent = itemName;
                document.getElementById('confirmDelete').setAttribute('data-form-id', formId);
            });
        });

        document.getElementById('confirmDelete').addEventListener('click', function () {
            const formId = this.getAttribute('data-form-id');
            console.log('Confirm Delete clicked. Submitting Form ID:', formId);
            if (formId) {
                const form = document.getElementById(formId);
                if (form) {
                    form.submit();
                } else {
                    console.error('Form not found for ID:', formId);
                }
            } else {
                console.error('No form ID set on confirmDelete button');
            }
        });

        // Update modal logic
        document.querySelectorAll('[data-bs-target="#updateModal"]').forEach(button => {
            button.addEventListener('click', function () {
                const nivelId = this.getAttribute('data-nivel-id');
                const nivelNome = this.getAttribute('data-nivel-nome');
                
                console.log('Editar clicked. Nivel ID:', nivelId, 'Nome:', nivelNome);
                
                // Update the form action and fields
                const form = document.getElementById('formUpdate');
                form.action = '/admin/menu/acesso/update/' + nivelId;
                document.getElementById('nivelId').value = nivelId;
                document.getElementById('nomeUpdate').value = nivelNome;
            });
        });
    });
</script>
@endpush