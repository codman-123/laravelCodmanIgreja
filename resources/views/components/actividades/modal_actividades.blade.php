<div class="modal fade" id="modalActividade" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <form id="formActividade" method="Post" action="{{ route('admin.menu.actividade.store')}}">
          @csrf
          <div class="modal-body">
            <!-- Conteúdo do formulário -->
            <div class="mb-3">
              @error("nome")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="nomeCurso" class="form-label">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" required>
            </div>
            <div class="mb-3">
              @error("descricao")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Descrição</label>
              <input type="text" class="form-control" id="descricao" name="descricao"/>
            </div>
            <div class="mb-3">

              @error("data_inicio")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Data inicio</label>
              <input type="date" min="{{ date('Y-m-d')}}" class="form-control" id="data_inicio" name="data_inicio"/>

            </div>
            <div class="mb-3">

              @error("data_fim")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Data fim</label>
              <input type="date" min="{{ date('Y-m-d')}}" class="form-control" id="data_fim" name="data_fim"/>

            </div>
            <div class="mb-3">

              @error("horario_inicio")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Horário de inicio</label>
              <input type="time"  class="form-control" id="horario_inicio" name="horario_inicio"/>

            </div>
            <div class="mb-3">

              @error("horario_fim")
                <p class="erro">{{$message}}</p>
              @enderror
              <label for="descricaoCurso" class="form-label">Horário de fim</label>
              <input type="time" class="form-control" id="horario_fim" name="horario_fim"/>

            </div>

            <div class="mb-3">
              @error('status')
                  <p class="erro">{{ $message}}</p>
               @enderror
              <label for="statusCurso" class="form-label">Status</label>
              <select class="form-select" id="statusCurso" name="status" required>
                <option value="" id=""  disabled selected>Status</option>
                  <option value="{{ 1 }}" class="statusOptions">Activa</option>
                  <option value="{{ 0 }}" class="statusOptions">Inactiva</option>
               
              </select>
            </div>
          
            <div class="row">


              <div class="{{ auth()->user()->nivel_acesso_id != 1 ? 'col-md-12' : 'col-md-6'}} mb-3">
                @error("local")
                <p class="erro">{{$message}}</p>
              @enderror
                <label for="horarioCurso" class="form-label">Local</label>
                <input type="text" class="form-control" id="local" name="local" required>
              </div>
              @cannot('secretario')
                 <div class="col-md-6 mb-3">
                @error('sede_id')
                <p class="erro">{{ $message}}</p>
                @enderror
                <label for="statusCurso" class="form-label">Sede</label>
                <select class="form-select"   name="sede_id" required>

                    <option disabled selected>Sede</option>
                  @foreach ($sedes as $sede )
                     <option class="sedeOptions" value="{{ $sede->id}}" >{{ $sede->nome}}</option>
                  @endforeach
                </select>
              </div>

              @endcannot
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
