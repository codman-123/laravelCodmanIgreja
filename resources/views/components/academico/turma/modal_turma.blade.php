
<div class="modal fade" id="modalTurma" tabindex="-1" aria-labelledby="modalTurmaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTurmaLabel">Novo Turma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.menu.turma.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome') }}" required maxlength="25">
                            @error('nome')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="professor_id" class="form-label">Professor</label>
                            <select class="form-select" id="professor_id" name="professor_id" required>
                                <option value="" disabled {{ old('professor_id') ? '' : 'selected' }}>Selecione uma sede</option>
                                @foreach ($professores as $professor)
                                    <option value="{{ $professor->id }}" {{ old('professor_id') == $professor->id ? 'selected' : '' }}>{{ $professor->nome }} {{ $professor->sobrenome }}</option>
                                @endforeach
                            </select>
                            @error('professor_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="curso_id" class="form-label">Curso</label>
                                <select class="form-select" id="curso_id" name="curso_id" required>
                                    <option value="" disabled {{ old('curso_id') ? '' : 'selected' }}>Selecione uma curso</option>
                                    @foreach ($cursos as $curso)
                                        <option value="{{ $curso->id }}" {{ old('curso_id') == $curso->id ? 'selected' : '' }}>{{ $curso->nome }}</option>
                                    @endforeach
                                </select>
                                @error('curso_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="sede_id" class="form-label">Sede</label>
                                <select class="form-select" id="sede_id" name="sede_id" required>
                                    <option value="" disabled {{ old('sede_id') ? '' : 'selected' }}>Selecione uma sede</option>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                                    @endforeach
                                </select>
                                @error('sede_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="capacidade" class="form-label">capacidade</label>
                            <input type="text" class="form-control" id="capacidade" name="capacidade" value="{{ old('capacidade') }}" required maxlength="25">
                            @error('capacidade')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Iniciando" selected>Iniciando</option>
                                <option value="Em Andamento">Em Andamento</option>
                                <option value="concluido">Concluída</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="horario_inicio" class="form-label">horario_inicio</label>
                            <input type="time" class="form-control" id="horario_inicio" name="horario_inicio" value="{{ old('horario_inicio') }}" required maxlength="25">
                            @error('horario_inicio')
                                <div class="time-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="horario_fim" class="form-label">horario_fim</label>
                            <input type="time" class="form-control" id="horario_fim" name="horario_fim" value="{{ old('horario_fim') }}" required maxlength="25">
                            @error('horario_fim')
                                <div class="time-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Criar Turma</button>
                </div>
            </form>
        </div>
    </div>
</div>

