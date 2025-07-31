<!--  Modal de Exclusão -->  
<div class="modal fade" id="modalExclusaoUser" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="post" id="formExclusao">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Exclusão de Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="lead" id="p_exclusao">Tem A certeza que pretendes excluir  </p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Confirmar</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </form>
    </div>
</div>

