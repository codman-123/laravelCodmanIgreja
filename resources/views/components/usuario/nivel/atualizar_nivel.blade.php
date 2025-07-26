<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header bg-light">
              <h5 class="modal-title text-success fw-bold" id="updateModalLabel">Editar Nível de Acesso</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <form id="formUpdate" method="POST" action="">
              @csrf
              @method('PUT')
              <input type="hidden" name="id" id="nivelId">
              <div class="modal-body">
                  <div class="row">
                      <div class="col-md-6 mb-3">
                          <label for="nomeUpdate" class="form-label">Nome do Nível</label>
                          <input type="text" class="form-control" id="nomeUpdate" name="nome" required>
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