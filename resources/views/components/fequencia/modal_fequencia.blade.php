<div class="modal fade" id="modalfrequencia" tabindex="-1" aria-labelledby="modalfrequenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalfrequenciaLabel">Nova Presença</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.menu.frequencia.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="turma_id" class="form-label">Turma</label>
                            <select class="form-select" id="turma_id" name="turma_id" required>
                                <option value="" disabled {{ old('turma_id') ? '' : 'selected' }}>Selecione uma turma</option>
                                @foreach ($turmas as $turma)
                                    <option value="{{ $turma->id }}" {{ old('turma_id') == $turma->id ? 'selected' : '' }}>{{ $turma->nome }}</option>
                                @endforeach
                            </select>
                            @error('turma_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="user_id" class="form-label">Aluno</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="" disabled selected>Selecione uma turma primeiro</option>
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            @if (auth()->user()->nivel_acesso_id != 2)
                                <label for="sede_id" class="form-label">Sede</label>
                                <select class="form-select" id="sede_id" name="sede_id" required>
                                    <option value="" {{ old('sede_id') ? '' : 'selected' }}>Selecione...</option>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                                    @endforeach
                                </select>
                                @error('sede_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            @else
                                <label class="form-label">Sede</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->sede->nome ?? 'N/A' }}" readonly>
                                <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="data" class="form-label">Dia de aula</label>
                            <input type="date" class="form-control" id="data" name="data" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" readonly required>
                            @error('data')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="hora_entrada" class="form-label">Hora Entrada</label>
                            <input type="time" class="form-control" id="hora_entrada" name="hora_entrada" value="{{ old('hora_entrada') }}" required>
                            @error('hora_entrada')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="hora_saida" class="form-label">Hora Saida</label>
                            <input type="time" class="form-control" id="hora_saida" name="hora_saida" value="{{ old('hora_saida') }}" required>
                            @error('hora_saida')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="observacoes" class="form-label">Observações</label>
                            <input type="text" class="form-control" id="observacoes" name="observacoes" value="{{ old('observacoes') }}" maxlength="255">
                            @error('observacoes')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Presente" {{ old('status') == 'Presente' ? 'selected' : '' }}>Presente</option>
                                <option value="Ausente" {{ old('status') == 'Ausente' ? 'selected' : '' }}>Ausente</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Criar Presença</button>
                </div>
            </form>
        </div>
    </div>
</div>
