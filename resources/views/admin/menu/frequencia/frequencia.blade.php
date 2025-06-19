@extends('admin.layout')

@section('title', 'Dashboard - Presenças')

@section('content')

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.fequencia.excluir.excluir')
    @include('components.fequencia.modal_fequencia')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Presenças</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.frequencia.index') }}">Presenças</a></li>
                <li class="breadcrumb-item active" aria-current="page">Gerenciar</li>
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

<!-- Formulário de Marcação de Presença em Massa -->
<div class="card mb-4">
    <div class="card-header">
        <h5>Marcar Presença em Massa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.menu.frequencia.storeMultiple') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="turma_id_mass" class="form-label">Turma</label>
                    <select class="form-select" id="turma_id_mass" name="turma_id" required>
                        <option value="" disabled selected>Selecione uma turma</option>
                        @foreach ($turmas as $turma)
                            <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                        @endforeach
                    </select>
                    @error('turma_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="sede_id_mass" class="form-label">Sede</label>
                    @if (auth()->user()->nivel_acesso_id != 2)
                        <select class="form-select" id="sede_id_mass" name="sede_id" required>
                            <option value="" disabled selected>Selecione...</option>
                            @foreach ($sedes as $sede)
                                <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                            @endforeach
                        </select>
                        @error('sede_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    @else
                        <input type="text" class="form-control" value="{{ auth()->user()->sede->nome ?? 'N/A' }}" readonly>
                        <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                    @endif
                </div>
                <div class="col-md-4 mb-3">
                    <label for="data_mass" class="form-label">Dia de aula</label>
                    <input type="date" class="form-control" id="data_mass" name="data" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" readonly required>
                    @error('data')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="hora_entrada_mass" class="form-label">Hora Entrada</label>
                    <input type="time" class="form-control" id="hora_entrada_mass" name="hora_entrada" required>
                    @error('hora_entrada')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_saida_mass" class="form-label">Hora Saída</label>
                    <input type="time" class="form-control" id="hora_saida_mass" name="hora_saida" required>
                    @error('hora_saida')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover" id="alunos-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all-alunos"></th>
                            <th>Aluno</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="alunos-tbody">
                        <tr>
                            <td colspan="3" class="text-center">Selecione uma turma</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-success">Marcar Presenças</button>
        </form>
    </div>
</div>

<!-- Tabela de Frequências Existentes -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <form action="{{ route('admin.menu.frequencia.index') }}" method="GET" class="d-flex align-items-center">
                <input type="text" name="search" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" value="{{ request('search') }}">
                <select name="search_type" class="form-select form-select-sm me-2" id="searchType">
                    <option value="id" {{ request('search_type') == 'id' ? 'selected' : '' }}>ID</option>
                    <option value="nome" {{ request('search_type') == 'nome' ? 'selected' : '' }}>Nome</option>
                </select>
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit" id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>
            </form>
        </div>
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
                        <th scope="col">Hora Saída</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($frequencias as $frequencia)
                        <tr>
                            <td>{{ $frequencia->id }}</td>
                            <td>{{ $frequencia->user->name ?? 'N/A' }} {{ $frequencia->user->sobrenome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->turma->nome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $frequencia->data }}</td>
                            <td>{{ $frequencia->hora_entrada }}</td>
                            <td>{{ $frequencia->hora_saida }}</td>
                            <td>{{ $frequencia->status }}</td>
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
                                            @include('components.fequencia.excluir.botao_excluir', ['frequencia' => $frequencia])
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($frequencias->isEmpty())
                        <tr>
                            <td colspan="9" class="text-center">Nenhuma frequência encontrada.</td>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Carregar alunos no formulário de presença em massa
    const turmaSelectMass = document.getElementById('turma_id_mass');
    const alunosTbody = document.getElementById('alunos-tbody');
    const selectAllCheckbox = document.getElementById('select-all-alunos');

    turmaSelectMass.addEventListener('change',

function () {
        const turmaId = this.value;
        if (turmaId) {
            fetch('{{ url('/admin/menu/frequencia/alunos-por-turma') }}/' + turmaId, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro: ${response.status} - ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                alunosTbody.innerHTML = '';
                if (data.error) {
                    alunosTbody.innerHTML = `<tr><td colspan="3" class="text-center">${data.error}</td></tr>`;
                } else if (data.length === 0) {
                    alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum aluno encontrado</td></tr>';
                } else {
                    data.forEach(aluno => {
                        alunosTbody.innerHTML += `
                            <tr>
                                <td><input type="checkbox" name="alunos[${aluno.id}][selected]" value="1"></td>
                                <td>${aluno.name} ${aluno.sobrenome}</td>
                                <td>
                                    <select name="alunos[${aluno.id}][status]" class="form-select">
                                        <option value="Presente">Presente</option>
                                        <option value="Ausente">Ausente</option>
                                    </select>
                                </td>
                            </tr>
                        `;
                    });
                }
            })
            .catch(error => {
                console.error('Erro ao carregar alunos:', error);
                alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Erro ao carregar alunos</td></tr>';
            });
        } else {
            alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Selecione uma turma</td></tr>';
        }
    });

    selectAllCheckbox.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('#alunos-tbody input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Carregar alunos no modal de criação de frequência
    const turmaSelectModal = document.getElementById('turma_id');
    const alunoSelectModal = document.getElementById('user_id');

    if (turmaSelectModal && alunoSelectModal) {
        turmaSelectModal.addEventListener('change', function () {
            const turmaId = this.value;
            if (turmaId) {
                fetch('{{ url('/admin/menu/frequencia/alunos-por-turma') }}/' + turmaId, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Erro: ${response.status} - ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    alunoSelectModal.innerHTML = '<option value="" disabled selected>Selecione um aluno</option>';
                    if (data.error) {
                        alunoSelectModal.innerHTML += `<option value="" disabled>${data.error}</option>`;
                    } else if (data.length === 0) {
                        alunoSelectModal.innerHTML += '<option value="" disabled>Nenhum aluno encontrado</option>';
                    } else {
                        data.forEach(aluno => {
                            const option = document.createElement('option');
                            option.value = aluno.id;
                            option.textContent = `${aluno.name} ${aluno.sobrenome}`;
                            alunoSelectModal.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar alunos:', error);
                    alunoSelectModal.innerHTML = '<option value="" disabled>Erro ao carregar alunos</option>';
                });
            } else {
                alunoSelectModal.innerHTML = '<option value="" disabled>Selecione uma turma primeiro</option>';
            }
        });
    }
});
</script>
@endpush
