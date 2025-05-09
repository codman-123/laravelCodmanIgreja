@extends('admin.layout')

@section('title', 'Editar Usuário')

@section('content')
<div class="container-fluid mt-4 mb-4">
    <h2 class="text-success fw-bold">Editar Usuário</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.menu.usuario.update', $usuario->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="25" value="{{ old('name', $usuario->name) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="s_nome" class="form-label">Segundo Nome</label>
                <input type="text" class="form-control" id="s_nome" name="s_nome" maxlength="25" value="{{ old('s_nome', $usuario->s_nome) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="sobrenome" class="form-label">Sobrenome</label>
                <input type="text" class="form-control" id="sobrenome" name="sobrenome" maxlength="25" value="{{ old('sobrenome', $usuario->sobrenome) }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="bi" class="form-label">BI</label>
                <input type="text" class="form-control" id="bi" name="bi" maxlength="15" value="{{ old('bi', $usuario->bi) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="nascimento" class="form-label">Data de Nascimento</label>
                <input type="date" class="form-control" id="nascimento" name="nascimento" value="{{ old('nascimento', $usuario->nascimento) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="endereco" class="form-label">Endereco</label>
                <input type="text" class="form-control" id="endereco" name="endereco" value="{{ old('endereco', $usuario->endereco) }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="25" value="{{ old('email', $usuario->email) }}" required>
            </div>
            <div class="col-md-3 mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" class="form-control" id="telefone" name="telefone" value="{{ old('telefone', $usuario->telefone) }}" required>
            </div>
            <div class="col-md-3 mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <option value="Presidente" {{ old('tipo', $usuario->tipo) == 'Presidente' ? 'selected' : '' }}>Presidente</option>
                </select>

            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Senha (opcional)</label>
                <input type="password" class="form-control" id="password" name="password" minlength="8" placeholder="Deixe em branco para manter a senha atual">
            </div>
            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" placeholder="Confirme a nova senha">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sede_id" class="form-label">Sede</label>
                <select class="form-select" id="sede_id" name="sede_id" required>
                    <option value="">Selecione uma sede</option>
                    @foreach ($sedes as $sede)
                        <option value="{{ $sede->id }}" {{ old('sede_id', $usuario->sede_id) == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="nivel_acesso_id" class="form-label">Nível de Acesso</label>
                <select class="form-select" id="nivel_acesso_id" name="nivel_acesso_id" required>
                    <option value="">Selecione um nível</option>
                    @foreach ($niveisAcesso as $nivel)
                        <option value="{{ $nivel->id }}" {{ old('nivel_acesso_id', $usuario->nivel_acesso_id) == $nivel->id ? 'selected' : '' }}>{{ $nivel->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Ativo" {{ old('status', $usuario->status) == 'Ativo' ? 'selected' : '' }}>Ativo</option>
                    <option value="Inativo" {{ old('status', $usuario->status) == 'Inativo' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="{{ route('admin.menu.usuario.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
