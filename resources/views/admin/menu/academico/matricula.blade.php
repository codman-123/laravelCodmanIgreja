@extends('admin.layout')

@section('title', 'Dashboard - Matrículas')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Matrículas</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Acadêmico</a></li>
                <li class="breadcrumb-item active" aria-current="page">Matrículas</li>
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
            <form action="{{ route('admin.menu.matricula.index') }}" method="GET" class="d-flex align-items-center">
                <input type="text" name="search" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" value="{{ request('search') }}">
                <select name="search_type" class="form-select form-select-sm me-2" id="searchType">
                    <option value="id" {{ request('search_type') == 'id' ? 'selected' : '' }}>ID</option>
                    <option value="aluno" {{ request('search_type') == 'aluno' ? 'selected' : '' }}>Aluno</option>
                    <option value="turma" {{ request('search_type') == 'turma' ? 'selected' : '' }}>Turma</option>
                </select>
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit" id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>
            </form>
        </div>

        <!-- Botão para matrícula em lote -->
        <a href="{{ route('admin.menu.matricula.lote') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-users me-1"></i> Matrícula em Lote
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Aluno</th>
                        <th scope="col">Email</th>
                        <th scope="col">Turma</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Data Matrícula</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matriculas as $matricula)
                    <tr>
                        <td>{{ $matricula->id }}</td>
                        <td>{{ $matricula->user->name }} {{ $matricula->user->sobrenome }}</td>
                        <td>{{ $matricula->user->email }}</td>
                        <td>{{ $matricula->turma->nome }}</td>
                        <td>{{ $matricula->sede->nome ?? 'N/A' }}</td>
                        <td>{{ $matricula->data_matricula ? \Carbon\Carbon::parse($matricula->data_matricula)->format('d/m/Y') : 'N/A' }}</td>
                       
                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Nenhuma matrícula encontrada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modais para Editar Matrícula -->
@foreach($matriculas as $matricula)
<div class="modal fade" id="editMatriculaModal{{ $matricula->id }}" tabindex="-1" aria-labelledby="editMatriculaModalLabel{{ $matricula->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="editMatriculaModalLabel{{ $matricula->id }}">Editar Matrícula</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form -->
            <form action="{{ route('admin.menu.matricula.update', $matricula->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- First Row: Aluno, Status -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aluno</label>
                            <input type="text" class="form-control" value="{{ $matricula->user->name }} {{ $matricula->user->sobrenome }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status{{ $matricula->id }}" class="form-label">Status</label>
                            <select class="form-select" id="status{{ $matricula->id }}" name="status" required>
                                <option value="ativo" {{ old('status', $matricula->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="inativo" {{ old('status', $matricula->status) == 'inativo' ? 'selected' : '' }}>Inativo</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Second Row: Turma, Data Matrícula -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="turma_id{{ $matricula->id }}" class="form-label">Turma</label>
                            <select class="form-select" id="turma_id{{ $matricula->id }}" name="turma_id" required>
                                <option value="" {{ old('turma_id') ? '' : 'selected' }}>Selecione...</option>
                                @foreach ($turmas as $turma)
                                    <option value="{{ $turma->id }}"
                                        {{ old('turma_id', $matricula->turma_id) == $turma->id ? 'selected' : '' }}>
                                        {{ $turma->nome }} ({{ $turma->capacidade }} vagas)
                                    </option>
                                @endforeach
                            </select>
                            @error('turma_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="data_matricula{{ $matricula->id }}" class="form-label">Data de Matrícula</label>
                            <input type="date" class="form-control" id="data_matricula{{ $matricula->id }}" name="data_matricula"
                                value="{{ old('data_matricula', $matricula->data_matricula ? \Carbon\Carbon::parse($matricula->data_matricula)->format('Y-m-d') : '') }}">
                            @error('data_matricula')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Atualizar Matrícula</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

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
