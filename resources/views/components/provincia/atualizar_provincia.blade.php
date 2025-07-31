<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Atualizar Registro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formCurso" method="POST" action="{{ route('admin.menu.provincia.update', $provincia->id) }}">
                @csrf
                @method('PUT')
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
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nomeCurso" name="nome" value="{{ old('nome', $provincia->nome) }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Campo Sigla -->
                    <div class="mb-3">
                        <label for="siglaCurso" class="form-label">Sigla</label>
                        <input type="text" class="form-control @error('sigla') is-invalid @enderror" id="siglaCurso" name="sigla" value="{{ old('sigla', $provincia->sigla) }}" required>
                        @error('sigla')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
