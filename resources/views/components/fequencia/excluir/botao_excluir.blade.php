<form action="{{ route('admin.menu.frequencia.destroy', $frequencia->id) }}" method="POST">
    @csrf
    @method('DELETE') <!-- Adiciona o método DELETE -->
    <button type="submit" class="dropdown-item text-danger">
        <i class="fas fa-trash-alt me-2"></i> Excluir
    </button>
</form>
