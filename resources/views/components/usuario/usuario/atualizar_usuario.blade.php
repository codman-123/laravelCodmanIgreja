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
            <div class="modal-body">
                <!-- First Block: Nome, Sobrenome, Email -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $usuario->name) }}" required maxlength="50">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="sobrenome" class="form-label">Sobrenome</label>
                        <input type="text" class="form-control" id="sobrenome" name="sobrenome"
                            value="{{ old('sobrenome', $usuario->sobrenome) }}" required maxlength="50">
                        @error('sobrenome')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $usuario->email) }}" required maxlength="100">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Second Block: BI, Telefone, Data de Nascimento -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="bi" class="form-label">BI (Bilhete de Identidade)</label>
                        <input type="text" class="form-control" id="bi" name="bi"
                            value="{{ old('bi', $usuario->bi) }}" required maxlength="15">
                        @error('bi')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="telefone" name="telefone"
                            value="{{ old('telefone', $usuario->telefone) }}" required maxlength="20">
                        @error('telefone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento"
                            value="{{ old('data_nascimento', $usuario->data_nascimento ? date('Y-m-d', strtotime($usuario->data_nascimento)) : '') }}"
                            required>
                        @error('data_nascimento')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Third Block: Nível Acadêmico, Gênero, Município -->
                <div class="row">
                    <div class="col-md-4 mb-3" id="nivelAcademicoBlock" style="display: none;">
                        <label for="nivel_academico_id" class="form-label">Nível Acadêmico</label>
                        <select id="nivel_academico_id" name="nivel_academico_id" class="form-control">
                            <option value="">Selecione...</option>
                            @foreach ($niveisAcademicos as $academicos)
                                <option value="{{ $academicos->id }}"
                                    {{ old('nivel_academico_id',$usuario->nivel_academico_id) == $academicos->id ? 'selected' : '' }}>
                                    {{ $academicos->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('nivel_academico_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="genero" class="form-label">Gênero</label>
                        <select id="genero" name="genero" class="form-control" required>
                            <option value="">Selecione...</option>
                            <option value="Masculino"
                                {{ old('genero', $usuario->genero) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="Feminino" {{ old('genero', $usuario->genero) == 'Feminino' ? 'selected' : '' }}>
                                Feminino</option>
                        </select>
                        @error('genero')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="municipio_id" class="form-label">Município</label>
                        <select id="municipio_id" name="municipio_id" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach ($municipios as $municipio)
                                <option value="{{ $municipio->id }}"
                                    {{ old('municipio_id', $usuario->municipio_id) == $municipio->id ? 'selected' : '' }}>
                                    {{ $municipio->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('municipio_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Fourth Block: Nível de Acesso, Status, Sede -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="nivel_acesso_id" class="form-label">Nível de Acesso</label>
                        <select class="form-select" id="nivel_acesso_id" name="nivel_acesso_id" required>
                            <option value=""
                                {{ old('nivel_acesso_id', $usuario->nivel_acesso_id) ? '' : 'selected' }}>Selecione...
                            </option>
                            @foreach ($niveisAcesso as $nivel)
                                <option value="{{ $nivel->id }}"
                                    {{ old('nivel_acesso_id', $usuario->nivel_acesso_id) == $nivel->id ? 'selected' : '' }}>
                                    {{ $nivel->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('nivel_acesso_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="ativo" {{ old('status', $usuario->status) == 'ativo' ? 'selected' : '' }}>
                                Ativo</option>
                            <option value="inativo" {{ old('status', $usuario->status) == 'inativo' ? 'selected' : '' }}>
                                Inativo</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        @if (auth()->user()->nivel_acesso_id != 2)
                            <label for="sede_id" class="form-label">Sede</label>
                            <select class="form-select" id="sede_id" name="sede_id" required>
                                <option value="" {{ old('sede_id', $usuario->sede_id) ? '' : 'selected' }}>
                                    Selecione...</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}"
                                        {{ old('sede_id', $usuario->sede_id) == $sede->id ? 'selected' : '' }}>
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
                </div>

                <!-- Fifth Block: Password, Confirmar Password -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Senha (deixe em branco para não alterar)</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" minlength="8">
                        @error('password_confirmation')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('admin.menu.usuario.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function toggleNivelAcademico() {
        var nivelAcesso = document.getElementById('nivel_acesso_id').value;
        var block = document.getElementById('nivelAcademicoBlock');
        if (nivelAcesso == '4') {
            block.style.display = '';
            document.getElementById('nivel_academico_id').setAttribute('required', 'required');
        } else {
            block.style.display = 'none';
            document.getElementById('nivel_academico_id').removeAttribute('required');
            document.getElementById('nivel_academico_id').value = '';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('nivel_acesso_id').addEventListener('change', toggleNivelAcademico);
        toggleNivelAcademico(); // Executa ao carregar para manter o estado correto
    });
</script>
@endpush
