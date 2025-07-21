<button onclick="onDeleteActividade(this)" value="{{ $url }}" style="outline: none;border:none;background:none" type="submit"
class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteModalActividade">
    <i class="fas fa-trash-alt me-2 text-danger"></i>Excluir
    <input type="hidden" class="itemValueActividade" value="{{ $item }}">
</button>
