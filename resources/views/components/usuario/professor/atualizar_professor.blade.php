<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <form id="formCurso" method="" action="">
        <div class="modal-body">
          <!-- Conteúdo do formulário -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nomeCurso" class="form-label">Nome Completo</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">Data_Nascimento</label>
            <input type="date" class="form-control" id="nomeCurso" name="nome" required>
            </div>
          </div>
         
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">Endereço</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">BI</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

          </div>

          <div class="row">

            <div class="col-md-5 mb-1">
              <label for="descricaoCurso" class="form-label">Email</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div> 

            <div class="col-md-3 mb-1">
              <label for="horarioCurso" class="form-label">Telefone</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-3 mb-3">
              <label for="horarioCurso" class="form-label">Tipo</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Senha</label>
              <input type="email" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Sede</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Nível_Acesso</label>
              <input type="email" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="statusCurso" class="form-label">Status</label>
              <select class="form-select" id="statusCurso" name="status" required>
                <option value="1" selected>Ativo</option>
                <option value="0">Inativo</option>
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

