
<div class="modal fade" id="modalSede" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <form id="formSede" method="post" action="{{ route('sede.store')}}">
          @csrf
        <div class="modal-body">
          <!-- Conteúdo do formulário -->
          <div class="mb-3">
              @error('nome')
                  <p class="erro">{{ $message}}</p>
              @enderror
            <label for="nomeCurso" class="form-label">Nome</label>
            <input type="text" id="nome" class="form-control" id="nomeCurso" name="nome" required>
          </div>
          <div class="mb-3">
              @error('telefone')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="descricaoCurso" class="form-label">Telefone</label>
            <input type="tel" id="telefone" maxlength="9" class="form-control" id="descricaoCurso" name="telefone"/>
          </div>
          <div class="mb-3">
              @error('email')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="fotoCurso" class="form-label">email</label>
            <input type="email" id="email" class="form-control" id="fotoCurso" name="email" accept="image/*">
          </div>
          <div class="mb-3">
              @error('data_fundacao')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="fotoCurso" class="form-label">Data_Fundação</label>
            <input type="date" id="data" max="{{ date("Y-m-d")}}"  class="form-control" id="fotoCurso" name="data_fundacao" accept="image/*">
          </div>
          <div class="mb-3">
              @error('capacidade_de_alunos')
              <p class="erro">{{ $message}}</p>
          @enderror
            <label for="fotoCurso" class="form-label">Capacidade_Alunos</label>
            <input type="number" id="capacidade" class="form-control" id="fotoCurso" name="capacidade_de_alunos" accept="image/*">
          </div>
          <div class="mb-3">
              @error('provincia_id')
              <p class="erro">{{ $message}}</p>
              @enderror
              <label for="statusCurso" class="form-label">Provincia</label>
              <select class="form-select"  id="statusCurso" name="provincia_id" required>
                  
                  <option disabled selected>Província</option>
                @foreach ($provincias as $provincia )
                   <option class="provinciaOptions" value="{{ $provincia->id}}" >{{ $provincia->nome}}</option>
                @endforeach
              </select>
            </div>
          <div class="row">
              
            <div class="col-md-6 mb-3">
              @error('tipo')
              <p class="erro">{{ $message}}</p>
              @enderror
              <label for="horarioCurso" class="form-label">Tipo</label>
              <input type="text" class="form-control" id="tipo" name="tipo" required>
            </div>

            <div class="col-md-6 mb-3">
              @error('status_id')
                  <p class="erro">{{ $message}}</p>
               @enderror
              <label for="statusCurso" class="form-label">Status</label>
              <select class="form-select" id="statusCurso" name="status_id" required>
                <option value="" id=""  disabled selected>Status</option>
                @foreach ($status as $state )
                  <option value="{{ $state->id}}" class="statusOptions">{{ $state->nome}}</option>
                @endforeach
              </select>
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
  
  