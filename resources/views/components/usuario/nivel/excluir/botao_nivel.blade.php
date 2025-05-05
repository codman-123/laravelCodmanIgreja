 
<form id="deleteForm-{{ $nivel->id }}" action="{{ route('admin.acesso.delete', $nivel->id) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#deleteModal2" data-form-id="deleteForm-{{ $nivel->id }}" data-item-name="{{ $nivel->nome }}">
        <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
    </button>
</form>