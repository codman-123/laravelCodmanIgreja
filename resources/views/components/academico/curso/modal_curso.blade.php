<div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Curso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formCurso" method="post" action="{{ route('admin.menu.curso.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <input type="text" class="form-control" id="descricao" name="descricao" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <label for="horario_inicio" class="form-label">Horário Início</label>
                            <input type="time" class="form-control" id="horario_inicio" name="horario_inicio" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="horario_fim" class="form-label">Horário Fim</label>
                            <input type="time" class="form-control" id="horario_fim" name="horario_fim" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="duracao" class="form-label">Duração (meses)</label>
                            <input type="text" class="form-control" id="duracao" name="duracao" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="" disabled selected>Status</option>
                                <option value="ativo">Ativa</option>
                                <option value="inativo">Inativa</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            @php $user = auth()->user(); @endphp
                            <label for="sede_id" class="form-label">Sede</label>
                            @if($user->nivel_acesso_id == 2)
                                <input type="hidden" name="sede_id" value="{{ $user->sede_id }}">
                                <input type="text" class="form-control" value="{{ $user->sede->nome ?? 'Minha Sede' }}" readonly>
                            @else
                                <select class="form-select" name="sede_id" required>
                                    <option disabled selected>Sede</option>
                                    @foreach ($sedes as $sede )
                                        <option class="sedeOptions" value="{{ $sede->id}}" >{{ $sede->nome}}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
