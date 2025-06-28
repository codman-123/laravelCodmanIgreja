@extends('admin.layout')

@section('title', 'Dashboard - Usuário - Professor')

@section('content')
    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">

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
                <form method="GET" action="{{ route('admin.menu.usuario.index') }}" class="d-flex align-items-center">
                    <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" name="search">
                    <select class="form-select form-select-sm me-2" id="searchType" name="searchType">
                        <option value="id">ID</option>
                        <option value="name">Nome</option>
                        <option value="email">Email</option>
                    </select>
                    <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit">
                        <i class="fas fa-search me-1"></i> Pesquisar
                    </button>
                </form>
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
                            <th scope="col">Data de Nascimento</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Sede</th>
                            <th scope="col">Status</th>
                            {{-- Remover coluna de ações --}}
                            {{-- <th scope="col" class="text-center">Ações</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($professores as $professor)
                            <tr data-professor-id="{{ $professor->id }}">
                                <td>{{ $professor->id }}</td>
                                <td>{{ $professor->name }}</td>
                                <td>{{ $professor->sobrenome }}</td>
                                <td>{{ $professor->bi }}</td>
                                <td>{{ $professor->data_nascimento ? \Carbon\Carbon::parse($professor->data_nascimento)->format('d/m/Y') : 'N/A' }}</td>
                                <td>{{ $professor->telefone }}</td>
                                <td>{{ $professor->email }}</td>
                                <td>{{ $professor->sede->nome ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $professor->status == 'ativo' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $professor->status == 'ativo' ? 'Ativo' : 'Inativo' }}
                                    </span>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Update modal logic
            const editButtons = document.querySelectorAll('.edit-professor');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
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
                        const formAction = `{{ route('admin.menu.usuario.update', ':id') }}`
                            .replace(':id', data.id);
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
            updateForm.addEventListener('submit', function(event) {
                console.log('Update form submitted with action:', updateForm.action);
                console.log('Update form data:', new FormData(updateForm));
            });

            // Delete logic
            const deleteModal = document.getElementById('deleteModal');
            const deleteButtons = document.querySelectorAll('.delete-professor');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const professorId = this.getAttribute('data-id');
                    const professorNome = this.getAttribute('data-nome');
                    const professorUrl = this.getAttribute('data-url');
                    console.log('Delete modal data:', { id: professorId, nome: professorNome, url: professorUrl });

                    document.getElementById('professorName').textContent = professorNome;
                    const deleteForm = document.getElementById('deleteForm');
                    deleteForm.action = professorUrl;
                });
            });

            const deleteForm = document.getElementById('deleteForm');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const url = this.action;
                    console.log('Sending POST request with _method=DELETE to:', url);

                    const formData = new FormData();
                    formData.append('_method', 'DELETE');
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                    fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(deleteModal);
                            modal.hide();
                            alert(data.message);
                            const row = document.querySelector(`tr[data-professor-id="${data.id}"]`);
                            if (row) {
                                row.remove();
                            } else {
                                window.location.reload();
                            }
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao excluir professor:', error);
                        alert('Erro ao excluir professor: ' + (error.message || 'Erro desconhecido'));
                    });
                });
            }
        });
    </script>
@endpush
