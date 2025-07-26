<form action="{{ route('admin.menu.matricula.destroy', $matricula->id) }}" method="POST" style="display: inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="dropdown-item">
        <i class="fas fa-trash me-2 text-danger"></i> Excluir
    </button>
</form>