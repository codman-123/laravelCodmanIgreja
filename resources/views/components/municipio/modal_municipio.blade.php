<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formCurso" method="POST" action="{{ route('admin.menu.municipio.store') }}">
                @csrf
                <div class="modal-body">
                    <!-- Mensagens de sucesso ou erro -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->has('error'))
                        <div class="alert alert-danger">
                            {{ $errors->first('error') }}
                        </div>
                    @endif

                    <!-- Campo Nome -->
                    <div class="mb-3">
                        <label for="nomeCurso" class="form-label">Nome</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nomeCurso" name="nome" value="{{ old('nome') }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Campo Província -->
                    <div class="mb-3">
                        <label for="provinciaCurso" class="form-label">Província</label>
                        <select class="form-control @error('provincia_id') is-invalid @enderror" id="provinciaCurso" name="provincia_id" required>
                            <option value="">Selecione uma província</option>
                            @foreach ($provincias as $provincia)
                                <option value="{{ $provincia->id }}" {{ old('provincia_id') == $provincia->id ? 'selected' : '' }}>
                                    {{ $provincia->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('provincia_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
