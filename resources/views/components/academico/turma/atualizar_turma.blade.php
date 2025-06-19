@extends('admin.layout')

@section('title', 'Editar Turma')

@section('content')
    <div class="container-fluid mt-4 mb-4">
        <h2 class="text-success fw-bold">Editar Turma</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.menu.turma.update', $turma->id) }}">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome"
                        value="{{ old('nome', $turma->nome) }}"  required maxlength="25">
                        @error('nome')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="user_id" class="form-label">Professor</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="" disabled {{ old('user_id' , $turma->user_id) ? '' : 'selected' }}>Selecione um professor
                            </option>
                            @foreach ($professores as $professor)
                                <option value="{{ $professor->id }}"
                                    {{ old('user_id', $turma->user_id) == $professor->id ? 'selected' : '' }}>{{ $professor->name }}
                                    {{ $professor->sobrenome }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="submodulo_id" class="form-label">Submódulo</label>
                        <select class="form-select" id="submodulo_id" name="submodulo_id" required>
                            <option value="" disabled {{ old('submodulo_id', $turma->submodulo_id) ? '' : 'selected' }}>Selecione um
                                submódulo</option>
                            @foreach ($submodulos as $submodulo)
                                <option value="{{ $submodulo->id }}"
                                    {{ old('submodulo_id', $turma->submodulo_id) == $submodulo->id ? 'selected' : '' }}>{{ $submodulo->nome }}
                                </option>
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
                                <option value="" {{ old('sede_id', $turma->sede_id) ? '' : 'selected' }}>Selecione...</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}"
                                        {{ old('sede_id', $turma->sede_id) == $sede->id ? 'selected' : '' }}>
                                        {{ $sede->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sede_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        @else
                            <label class="form-label">Sede</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->sede->nome ?? 'N/A' }}"
                                readonly>
                            <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                        @endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="capacidade" class="form-label">Capacidade</label>
                        <input type="number" class="form-control" id="capacidade" name="capacidade"
                            value="{{ old('capacidade', $turma->capacidade) }}" required>
                        @error('capacidade')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="ativo" {{ old('status', $turma->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="inativo" {{ old('status', $turma->status) == 'inativo' ? 'selected' : '' }}>Inativo</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                            value="{{ old('data_inicio', $turma->data_inicio) }}" required>
                        @error('data_inicio')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim"
                            value="{{ old('data_fim', $turma->data_fim) }}" required>
                        @error('data_fim')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="horario_inicio" class="form-label">Horário Início</label>
                        <input type="time" class="form-control" id="horario_inicio" name="horario_inicio"
                            value="{{ old('horario_inicio', $turma->horario_inicio) }}" required>
                        @error('horario_inicio')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="horario_fim" class="form-label">Horário Fim</label>
                        <input type="time" class="form-control" id="horario_fim" name="horario_fim"
                            value="{{ old('horario_fim', $turma->horario_fim) }}" required>
                        @error('horario_fim')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('admin.menu.turma.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
