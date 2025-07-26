<form action="{{ route('admin.menu.submodulo.destroy', $submodulo->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="dropdown-item text-danger" style="background: none; border: none; padding: 0; margin: 0;">
        <i class="fas fa-trash-alt me-2 text-danger"></i> Excluir
    </button>
</form>