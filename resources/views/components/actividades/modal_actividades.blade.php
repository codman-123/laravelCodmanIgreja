<div class="modal fade" id="modalActividade" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Nova Atividade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formActividade" method="Post" action="{{ route('admin.menu.actividade.store')}}">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <input type="text" class="form-control" id="descricao" name="descricao"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="data_inicio" class="form-label">Data Início</label>
                            <input type="date" min="{{ date('Y-m-d')}}" class="form-control" id="data_inicio" name="data_inicio"/>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="data_fim" class="form-label">Data Fim</label>
                            <input type="date" min="{{ date('Y-m-d')}}" class="form-control" id="data_fim" name="data_fim"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="horario_inicio" class="form-label">Horário de Início</label>
                            <input type="time" class="form-control" id="horario_inicio" name="horario_inicio"/>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="horario_fim" class="form-label">Horário de Fim</label>
                            <input type="time" class="form-control" id="horario_fim" name="horario_fim"/>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="local" class="form-label">Local</label>
                            <input type="text" class="form-control" id="local" name="local" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="" disabled selected>Status</option>
                                <option value="1">Ativa</option>
                                <option value="0">Inativa</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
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
