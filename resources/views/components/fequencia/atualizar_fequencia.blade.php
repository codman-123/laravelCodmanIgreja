@extends('admin.layout')

@section('title', 'Editar Presença')

@section('content')
<div class="container-fluid mt-4 mb-4">
    <h2 class="text-success fw-bold">Editar Presença</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.menu.frequencia.update', $frequencia->id) }}">
        @csrf
        @method('PUT')
        <div class="modal-body">
            <div class="row">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="aluno_id" class="form-label">Aluno</label>
                        <select class="form-select" id="aluno_id" name="aluno_id" required>
                            <option value="" disabled {{ old('aluno_id') ? '' : 'selected' }}>Selecione um aluno</option>
                            @foreach ($alunos as $aluno)
                                <option value="{{ $aluno->id }}" {{ old('aluno_id') == $aluno->id ? 'selected' : '' }}>{{ $aluno->name }} {{ $aluno->sobrenome }}</option>
                            @endforeach
                        </select>
                        @error('aluno_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="turma_id" class="form-label">Turma</label>
                        <select class="form-select" id="turma_id" name="turma_id" required>
                            <option value="" disabled {{ old('turma_id') ? '' : 'selected' }}>Selecione uma turma</option>
                            @foreach ($turmas as $turma)
                                <option value="{{ $turma->id }}" {{ old('turma_id') == $turma->id ? 'selected' : '' }}>{{ $turma->nome }}</option>
                            @endforeach
                        </select>
                        @error('turma_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="sede_id" class="form-label">Sede</label>
                            <select class="form-select" id="sede_id" name="sede_id" required>
                                <option value="" disabled {{ old('sede_id') ? '' : 'selected' }}>Selecione uma sede</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                            @error('sede_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="data" class="form-label">Dia de aula</label>
                            <input type="date" class="form-control" id="data" name="data" value="{{ old('data') }}" required maxlength="25">
                            @error('data')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <input type="text" class="form-control" id="observacoes" name="observacoes" value="{{ old('observacoes') }}" required maxlength="25">
                        @error('observacoes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Presente" selected>Presente</option>
                            <option value="Ausente">Ausente</option>
                            <option value="Justificada">Justificada</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="hora_entrada" class="form-label">Hora Entrada</label>
                        <input type="time" class="form-control" id="hora_entrada" name="hora_entrada" value="{{ old('hora_entrada') }}" required maxlength="25">
                        @error('hora_entrada')
                            <div class="time-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="hora_saida" class="form-label">Hora Saida</label>
                        <input type="time" class="form-control" id="hora_saida" name="hora_saida" value="{{ old('hora_saida') }}" required maxlength="25">
                        @error('hora_saida')
                            <div class="time-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="{{ route('admin.menu.frequencia.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
