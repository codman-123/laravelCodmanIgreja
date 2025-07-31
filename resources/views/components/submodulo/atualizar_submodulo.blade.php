@extends('admin.layout')

@section('title', 'Editar Submódulo')

@section('content')
<div class="container-fluid mt-4 mb-4">
    <h2 class="text-success fw-bold">Editar Submódulo</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.menu.submodulo.update', $submodulo->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $submodulo->nome) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="ativo" {{ old('status', $submodulo->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                    <option value="inativo" {{ old('status', $submodulo->status) == 'inativo' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sede_id" class="form-label">Sede</label>
                <select class="form-select" id="sede_id" name="sede_id" required>
                    @foreach($sedes as $sede)
                        <option value="{{ $sede->id }}" {{ old('sede_id', $submodulo->sede_id) == $sede->id ? 'selected' : '' }}>
                            {{ $sede->nome }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="modulo_id" class="form-label">Módulo</label>
                <select class="form-select" id="modulo_id" name="modulo_id" required>
                    @foreach($modulos as $modulo)
                        <option value="{{ $modulo->id }}" {{ old('modulo_id', $submodulo->modulo_id) == $modulo->id ? 'selected' : '' }}>
                            {{ $modulo->nome }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" required>{{ old('descricao', $submodulo->descricao) }}</textarea>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="{{ route('admin.menu.submodulo.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

   
</div>
@endsection