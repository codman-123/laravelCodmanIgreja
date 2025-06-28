<div class="modal fade" id="editSubmoduloModal{{ $submodulo->id }}" tabindex="-1" aria-labelledby="editSubmoduloModalLabel{{ $submodulo->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSubmoduloModalLabel{{ $submodulo->id }}">Editar Submódulo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.menu.submodulo.update', $submodulo->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nome{{ $submodulo->id }}" class="form-label">Nome *</label>
                            <input type="text" class="form-control" id="nome{{ $submodulo->id }}" name="nome" value="{{ $submodulo->nome }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status{{ $submodulo->id }}" class="form-label">Status *</label>
                            <select class="form-select" id="status{{ $submodulo->id }}" name="status" required>
                                <option value="ativo" {{ $submodulo->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="inativo" {{ $submodulo->status == 'inativo' ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sede_id{{ $submodulo->id }}" class="form-label">Sede *</label>
                            <select class="form-select" id="sede_id{{ $submodulo->id }}" name="sede_id" required>
                                @foreach($sedes as $sede)
                                    <option value="{{ $sede->id }}" {{ $submodulo->sede_id == $sede->id ? 'selected' : '' }}>
                                        {{ $sede->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="modulo_id{{ $submodulo->id }}" class="form-label">Módulo *</label>
                            <select class="form-select" id="modulo_id{{ $submodulo->id }}" name="modulo_id" required>
                                @foreach($modulos as $modulo)
                                    <option value="{{ $modulo->id }}" {{ $submodulo->modulo_id == $modulo->id ? 'selected' : '' }}>
                                        {{ $modulo->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao{{ $submodulo->id }}" class="form-label">Descrição *</label>
                        <textarea class="form-control" id="descricao{{ $submodulo->id }}" name="descricao" rows="3" required>{{ $submodulo->descricao }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach 