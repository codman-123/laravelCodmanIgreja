@extends('admin.layout')

@section('title', 'Dashboard - Usuário - Professor')

@section('content')
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.usuario.professor.excluir.excluir')
    @include('components.usuario.professor.modal_professor', [
        'niveleis' => $niveleis,
        'sedes' => $sedes,
    ])
    @include('components.usuario.professor.modal_update_professor', [
        'niveleis' => $niveleis,
        'sedes' => $sedes,
        'professor' => null,
    ])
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
            <form method="GET" action="{{ route('admin.menu.professor.index') }}" class="d-flex align-items-center">
                <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" name="search">
                <select class="form-select form-select-sm me-2" id="searchType" name="searchType">
                    <option value="id">ID</option>
                    <option value="name">Nome</option>
                </select>
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>
            </form>
        </div>
        @include('components.usuario.professor.botao_professor', [
            'niveleis' => $niveleis,
            'sedes' => $sedes,
        ])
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
                        <th scope="col">Data de Nascimento</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Nível de Acesso</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($professores as $professor)
                        <tr>
                            <td>{{ $professor->id }}</td>
                            <td>{{ $professor->nome }}</td>
                            <td>{{ $professor->sobrenome }}</td>
                            <td>{{ $professor->bi }}</td>
                            <td>{{ $professor->data_nascimento }}</td>
                            <td>{{ $professor->telefone }}</td>
                            <td>{{ $professor->email }}</td>
                            <td>{{ $professor->tipo }}</td>
                            <td>{{ $professor->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $professor->nivelAcesso->nome ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $professor->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $professor->status ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>
                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $professor->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $professor->id }}">
                                        <li>
                                            <button class="dropdown-item edit-professor" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalUpdateProfessor"
                                                    data-id="{{ $professor->id }}"
                                                    data-nome="{{ $professor->nome }}"
                                                    data-sobrenome="{{ $professor->sobrenome }}"
                                                    data-email="{{ $professor->email }}"
                                                    data-bi="{{ $professor->bi }}"
                                                    data-telefone="{{ $professor->telefone }}"
                                                    data-data_nascimento="{{ $professor->data_nascimento }}"
                                                    data-tipo="{{ $professor->tipo }}"
                                                    data-sede_id="{{ $professor->sede_id }}"
                                                    data-nivel_acesso_id="{{ $professor->nivel_acesso_id }}"
                                                    data-status="{{ $professor->status }}">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item delete-professor" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal2"
                                                    data-id="{{ $professor->id }}"
                                                    data-nome="{{ $professor->nome }}">
                                                <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($professores->hasPages())
                <div class="d-flex justify-content-end">
                    {{ $professores->links('vendor.pagination.bootstrap-5') }}
                </div>
            @endif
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
        // Update modal logic
        const editButtons = document.querySelectorAll('.edit-professor');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                try {
                    const modal = document.querySelector('#modalUpdateProfessor');
                    const form = modal.querySelector('#formUpdateProfessor');

                    // Get data from button attributes
                    const data = {
                        id: this.getAttribute('data-id'),
                        nome: this.getAttribute('data-nome') || '',
                        sobrenome: this.getAttribute('data-sobrenome') || '',
                        email: this.getAttribute('data-email') || '',
                        bi: this.getAttribute('data-bi') || '',
                        telefone: this.getAttribute('data-telefone') || '',
                        data_nascimento: this.getAttribute('data-data_nascimento') || '',
                        tipo: this.getAttribute('data-tipo') || '',
                        sede_id: this.getAttribute('data-sede_id') || '',
                        nivel_acesso_id: this.getAttribute('data-nivel_acesso_id') || '',
                        status: this.getAttribute('data-status') || ''
                    };

                    // Validate professor ID
                    if (!data.id || isNaN(data.id)) {
                        console.error('Invalid or missing professor ID for update:', data.id);
                        alert('Erro: ID do professor inválido. Por favor, tente novamente.');
                        return;
                    }

                    // Update form action
                    const formAction = `{{ route('admin.menu.professor.update', ':id') }}`.replace(':id', data.id);
                    form.action = formAction;
                    console.log('Update form action set to:', formAction);
                    console.log('Update form data:', data);

                    // Populate form fields
                    form.querySelector('#id').value = data.id;
                    form.querySelector('#nome').value = data.nome;
                    form.querySelector('#sobrenome').value = data.sobrenome;
                    form.querySelector('#email').value = data.email;
                    form.querySelector('#bi').value = data.bi;
                    form.querySelector('#telefone').value = data.telefone;
                    form.querySelector('#data_nascimento').value = data.data_nascimento;
                    form.querySelector('#tipo').value = data.tipo;
                    form.querySelector('#sede_id').value = data.sede_id;
                    form.querySelector('#nivel_acesso_id').value = data.nivel_acesso_id;
                    form.querySelector('#status').value = data.status;
                } catch (error) {
                    console.error('Error in update modal logic:', error);
                    alert('Erro ao carregar dados do professor. Verifique o console para detalhes.');
                }
            });
        });

        // Update form submission debug
        const updateForm = document.querySelector('#formUpdateProfessor');
        updateForm.addEventListener('submit', function (event) {
            console.log('Update form submitted with action:', updateForm.action);
            console.log('Update form data:', new FormData(updateForm));
        });

        // Delete modal logic
        let currentProfessorId = null;
        let currentProfessorNome = null;

        const deleteButtons = document.querySelectorAll('.delete-professor');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                try {
                    const modal = document.querySelector('#deleteModal2');
                    const professorNome = modal.querySelector('#professor-nome');
                    const professorId = modal.querySelector('#professor-id');

                    // Get data from button attributes
                    currentProfessorId = this.getAttribute('data-id');
                    currentProfessorNome = this.getAttribute('data-nome') || 'Desconhecido';

                    // Validate professor ID
                    if (!currentProfessorId || isNaN(currentProfessorId)) {
                        console.error('Invalid or missing professor ID for deletion:', currentProfessorId);
                        alert('Erro: ID do professor inválido. Por favor, tente novamente.');
                        return;
                    }

                    // Populate modal fields
                    professorNome.textContent = currentProfessorNome;
                    professorId.textContent = currentProfessorId;
                    console.log('Delete modal opened for professor ID:', currentProfessorId);
                } catch (error) {
                    console.error('Error in delete modal logic:', error);
                    alert('Erro ao carregar modal de exclusão. Verifique o console para detalhes.');
                }
            });
        });

        // Confirm delete via AJAX
        const confirmDeleteButtons = document.querySelectorAll('.confirm-delete-professor');
        confirmDeleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                try {
                    if (!currentProfessorId) {
                        console.error('No professor ID set for deletion');
                        alert('Erro: Nenhum professor selecionado para exclusão.');
                        return;
                    }

                    const url = `{{ route('admin.menu.professor.destroy', ':id') }}`.replace(':id', currentProfessorId);
                    console.log('Sending DELETE request to:', url);

                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => {
                        console.log('DELETE response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('DELETE response data:', data);
                        alert('Professor excluído com sucesso!');
                        // Close modal
                        const modal = document.querySelector('#deleteModal2');
                        const bootstrapModal = bootstrap.Modal.getInstance(modal);
                        bootstrapModal.hide();
                        // Reload page
                        window.location.reload();
                    })
                    .catch(error => {
                        console.error('Error during DELETE request:', error);
                        alert('Erro ao excluir professor: ' + error.message);
                    });
                } catch (error) {
                    console.error('Error in confirm delete logic:', error);
                    alert('Erro ao processar exclusão. Verifique o console para detalhes.');
                }
            });
        });
    });
</script>
@endpush