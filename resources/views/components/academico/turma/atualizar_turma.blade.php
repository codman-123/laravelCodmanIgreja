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
                    <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $turma->nome) }}" required maxlength="25">
                    @error('nome')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="professor_id" class="form-label">Professor</label>
                    <select class="form-select" id="professor_id" name="professor_id" required>
                        <option value="" disabled {{ old('professor_id', $turma->professor_id) ? '' : 'selected' }}>Selecione um professor</option>
                        @foreach ($professores as $professor)
                            <option value="{{ $professor->id }}" {{ old('professor_id', $turma->professor_id) == $professor->id ? 'selected' : '' }}>
                                {{ $professor->nome }} {{ $professor->sobrenome }}
                            </option>
                        @endforeach
                    </select>
                    @error('professor_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="submodulo_id" class="form-label">Curso</label>
                    <select class="form-select" id="submodulo_id" name="submodulo_id" required>
                        <option value="" disabled {{ old('submodulo_id', $turma->submodulo_id) ? '' : 'selected' }}>Selecione um curso</option>
                        @foreach ($cursos as $curso)
                            <option value="{{ $curso->id }}" {{ old('submodulo_id', $turma->submodulo_id) == $curso->id ? 'selected' : '' }}>{{ $curso->nome }}</option>
                        @endforeach
                    </select>
                    @error('submodulo_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="sede_id" class="form-label">Sede</label>
                    <select class="form-select" id="sede_id" name="sede_id" required>
                        <option value="" disabled {{ old('sede_id', $turma->sede_id) ? '' : 'selected' }}>Selecione uma sede</option>
                        @foreach ($sedes as $sede)
                            <option value="{{ $sede->id }}" {{ old('sede_id', $turma->sede_id) == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                        @endforeach
                    </select>
                    @error('sede_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="capacidade" class="form-label">Capacidade</label>
                    <input type="number" class="form-control" id="capacidade" name="capacidade" value="{{ old('capacidade', $turma->capacidade) }}" required>
                    @error('capacidade')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Iniciando" {{ old('status', $turma->status) == 'Iniciando' ? 'selected' : '' }}>Iniciando</option>
                        <option value="Em andamento" {{ old('status', $turma->status) == 'Em andamento' ? 'selected' : '' }}>Em andamento</option>
                        <option value="concluido" {{ old('status', $turma->status) == 'concluido' ? 'selected' : '' }}>Concluido</option>
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="horario_inicio" class="form-label">horario_inicio</label>
                    <input type="time" class="form-control" id="horario_inicio" name="horario_inicio" value="{{ old('horario_inicio') }}" required >
                    @error('horario_inicio')
                        <div class="time-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="horario_fim" class="form-label">horario_fim</label>
                    <input type="time" class="form-control" id="horario_fim" name="horario_fim" value="{{ old('horario_fim') }}" required >
                    @error('horario_fim')
                        <div class="time-danger">{{ $message }}</div>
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
