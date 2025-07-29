<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        
        <div class="modal-body">
        <form id="formCurso" enctype="multipart/form-data" method="post" action="{{ route('admin.menu.curso.store')}}">
          @csrf
            <!-- Conteúdo do formulário -->
            <div class="row mb-3">
              <div class="col-md-6 mb-3">
                @error('nome')
                  <p class="erro">{{ $message}}</p>
                @enderror
                <label for="nomeCurso" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
              </div>
              <div class="col-md-6 mb-3">
                @error('duracao')
                  <p class="erro">{{ $message}}</p>
                @enderror
                <label for="duracaoCurso" class="form-label">Duração (meses)</label>
                <input type="text" class="form-control" id="duracao" name="duracao" required>
              </div>
            </div>
            
            <div class="mb-3">
              @error('descricao')
                <p class="erro">{{ $message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Descrição</label>
              <textarea class="form-control" id="descricao" name="descricao" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
              @error('capa')
                <p class="erro">{{ $message}}</p>
              @enderror
              <label for="capaCurso" class="form-label">Imagem de Capa</label>
              <input type="file" class="form-control" id="capa" name="capa" accept="image/*">
            </div>

            <div class="row mb-3">
              <div class="col-md-6 mb-3">
                @error('horario_inicio')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="horarioInicio" class="form-label">Horário de Início</label>
                <input type="time" min="07:00" max="18:00" class="form-control" id="horario_inicio" name="horario_inicio" required>
              </div>

              <div class="col-md-6 mb-3">
                @error('horario_fim')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="horarioFim" class="form-label">Horário de Fim</label>
                <input type="time" min="07:00" max="18:00" class="form-control" id="horario_fim" name="horario_fim" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6 mb-3">
                @error('status')
                  <p class="erro">{{ $message}}</p>
                @enderror
                <label for="statusCurso" class="form-label">Status</label>
                <select class="form-select" id="statusCurso" name="status" required>
                  <option value="" disabled selected>Status</option>
                  <option value="ativo" class="statusOptions">Ativo</option>
                  <option value="inativo" class="statusOptions">Inativo</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                @error('sede_id')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="sedeCurso" class="form-label">Sede</label>
                @if (auth()->user()->nivel_acesso_id != 2)
                    <select class="form-select" id="sedeCurso" name="sede_id" required>
                        <option disabled selected>Sede</option>
                      @foreach ($sedes as $sede )
                         <option class="sedeOptions" value="{{ $sede->id}}" >{{ $sede->nome}}</option>
                      @endforeach
                    </select>
                @else
                    <input type="text" class="form-control" value="{{ auth()->user()->sede->nome ?? 'N/A' }}" readonly>
                    <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                @endif
              </div>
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
