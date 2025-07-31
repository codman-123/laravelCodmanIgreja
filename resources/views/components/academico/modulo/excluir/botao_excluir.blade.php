<button onclick="onDeleteModulo(this)" value="{{ $url }}" style="outline: none;border:none;background:none" type="submit"
class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteModalCurso">
    <i class="fas fa-trash-alt me-2 text-danger"></i>Excluir
    <input type="hidden" class="itemValueModulo" value="{{ $item }}">
</button>

