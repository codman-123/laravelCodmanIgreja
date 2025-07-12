
<div class="dropdown action-dropdown">
    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $municipio->id }}" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-ellipsis-v"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $municipio->id }}">
        <li>
            <a class="dropdown-item" href="{{ route('admin.menu.municipio.edit', $municipio->id) }}">
                <i class="fas fa-edit me-2 text-primary"></i> Editar
            </a>
        </li>
        <li>
            @include('components.municipio.excluir.botao_excluir', ['municipio' => $municipio])
        </li>
    </ul>
</div>
