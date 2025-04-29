
<button onclick="onDelete(this)" value="{{ $url }}" style="outline: none;border:none;background:none" type="submit"
class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal2">
    <i class="fas fa-trash-alt me-2 text-danger"></i>Excluir
    <input type="hidden" class="itemValueSede" value="{{ $item }}"> 
</button>
