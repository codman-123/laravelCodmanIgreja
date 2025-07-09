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
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <form action="{{ route('admin.menu.turma.index') }}" method="GET" class="d-flex align-items-center">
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
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTurma">
            <i class="fas fa-plus me-1"></i> Nova Turma
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Formador</th>
                        <th scope="col">Submódulo</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Capacidade</th>
                        <th scope="col">data Início</th>
                        <th scope="col">data fim</th>
                        <th scope="col">Horário Início</th>
                        <th scope="col">Horário Fim</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($turmas as $turma)
                        <tr>
                            <td>{{ $turma->id }}</td>
                            <td>{{ $turma->nome }}</td>
                            <td>{{ $turma->professor->name ?? 'N/A' }} {{ $turma->professor->sobrenome ?? 'N/A' }}</td>
                            <td>{{ $turma->submodulo->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->capacidade }}</td>
                            <td>{{ $turma->data_inicio }}</td>
                            <td>{{ $turma->data_fim }}</td>
                            <td>{{ $turma->horario_inicio }}</td>
                            <td>{{ $turma->horario_fim }}</td>
                            <td>{{ $turma->status }}</td>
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
                            <td colspan="10" class="text-center">Nenhuma Turma encontrada.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTurma" tabindex="-1" aria-labelledby="modalTurmaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTurmaLabel">Nova Turma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.menu.turma.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome') }}" required maxlength="25">
                            @error('nome')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="user_id" class="form-label">Professor</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>Selecione um professor</option>
                                @foreach ($professores as $professor)
                                    <option value="{{ $professor->id }}" {{ old('user_id') == $professor->id ? 'selected' : '' }}>{{ $professor->name }} {{ $professor->sobrenome }}</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="submodulo_id" class="form-label">Submódulo</label>
                            <select class="form-select" id="submodulo_id" name="submodulo_id" required>
                                <option value="" disabled {{ old('submodulo_id') ? '' : 'selected' }}>Selecione um submódulo</option>
                                @foreach ($submodulos as $submodulo)
                                    <option value="{{ $submodulo->id }}" {{ old('submodulo_id') == $submodulo->id ? 'selected' : '' }}>{{ $submodulo->nome }}</option>
                                @endforeach
                            </select>
                            @error('submodulo_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            @if (auth()->user()->nivel_acesso_id != 2)
                                <label for="sede_id" class="form-label">Sede</label>
                                <select class="form-select" id="sede_id" name="sede_id" required>
                                    <option value="" {{ old('sede_id') ? '' : 'selected' }}>Selecione...</option>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                                            {{ $sede->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sede_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            @else
                                <label class="form-label">Sede</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->sede->nome ?? 'N/A' }}" readonly>
                                <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                            @endif
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacidade" class="form-label">Capacidade</label>
                            <input type="number" class="form-control" id="capacidade" name="capacidade" value="{{ old('capacidade') }}" required>
                            @error('capacidade')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="ativo" {{ old('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="inativo" {{ old('status') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="data_inicio" class="form-label">Data Início</label>
                            <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="{{ old('data_inicio') }}" required>
                            @error('data_inicio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="data_fim" class="form-label">Data Fim</label>
                            <input type="date" class="form-control" id="data_fim" name="data_fim" value="{{ old('data_fim') }}" required>
                            @error('data_fim')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="horario_inicio" class="form-label">Horário Início</label>
                            <input type="time" class="form-control" id="horario_inicio" name="horario_inicio" value="{{ old('horario_inicio') }}" required>
                            @error('horario_inicio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="horario_fim" class="form-label">Horário Fim</label>
                            <input type="time" class="form-control" id="horario_fim" name="horario_fim" value="{{ old('horario_fim') }}" required>
                            @error('horario_fim')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Criar Turma</button>
                </div>
            </form>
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

@if (session("turma.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Turma Criada Com Sucesso !',
      timer: 1500,
      showConfirmButton: false
   });
</script>
@endif

@if ($errors->any())
   <script>
       Swal.fire({
           icon: 'error',
           title: 'Erro',
           text: 'Verifique os Dados e Tente Novamente'
       });
   </script>
@endif

@if (session("turma.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Turma Editada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("turma.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Turma Eliminada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
