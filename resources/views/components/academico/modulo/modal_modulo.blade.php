<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        
        <div class="modal-body">
          <form id="formModulo" method="post" action="{{ route('admin.menu.modulo.store')}}">
            @csrf
              <!-- Conteúdo do formulário -->
              <div class="mb-3">
                @error('nome')
                  <p class="erro">{{ $message}}</p>
                @enderror
                <label for="nomeCurso" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
              </div>
              <div class="mb-3">

                @error('descricao')
                  <p class="erro">{{ $message}}</p>
                @enderror
                <label for="descricaoCurso" class="form-label">Descrição</label>
                <input type="text" class="form-control" id="descricao" name="descricao" required>

              </div>
            <div class="mb-3 col-md-12">
                @error('curso_id')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="statusCurso" class="form-label">Curso</label>
                <select class="form-select"  id="statusCurso" name="curso_id" required>

                    <option disabled selected>Curso</option>
                  @foreach ($cursos as $curso )
                    <option class="cursoOptions" value="{{ $curso->id}}" >{{ $curso->nome}}</option>
                  @endforeach
                </select>
            </div>
            
            <div class="row">
              <div class="mb-3 col-md-6">
                @error('status')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="statusCurso" class="form-label">Status</label>
                <select class="form-select" id="statusCurso" name="status" required>
                  <option value="" id=""  disabled selected>Status</option>
                    <option value="{{ "ativo" }}" class="statusOptions">Activa</option>
                    <option value="{{ "inativo" }}" class="statusOptions">Inactiva</option>
                
                </select>
              </div>
              @cannot('presidente')
                <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
              @endcannot
              @cannot('secretario')
                <div class="mb-3 col-md-6">
                @error('sede_id')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="statusCurso" class="form-label">Sede</label>
                <select class="form-select"  id="statusCurso" name="sede_id" required>

                    <option disabled selected>Sede</option>
                  @foreach ($sedes as $sede )
                    <option class="sedeOptions" value="{{ $sede->id}}" >{{ $sede->nome}}</option>
                  @endforeach
                </select>
              </div>
              @endcannot
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-success">Salvar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
