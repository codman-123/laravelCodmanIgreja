<div class="modal fade" id="modalEditAvaliacao-{{ $avaliacao->id }}" tabindex="-1" aria-labelledby="modalEditAvaliacaoLabel-{{ $avaliacao->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalEditAvaliacaoLabel-{{ $avaliacao->id }}">Editar Avaliação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formAvaliacao" method="POST" action="{{ route('admin.menu.avaliacao.update', $avaliacao->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Disciplina -->
                    <div class="mb-3">
                        <label for="disciplina_id" class="form-label">Disciplina</label>
                        <select class="form-control" id="disciplina_id" name="disciplina_id">
                            <option value="">Selecione uma disciplina</option>
                            @foreach($disciplinas as $disciplina)
                                <option value="{{ $disciplina->id }}" {{ $avaliacao->disciplina_id == $disciplina->id ? 'selected' : '' }}>{{ $disciplina->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Tipo de Avaliação -->
                    <div class="mb-3">
                        <label for="tipo_de_avaliacao" class="form-label">Tipo de Avaliação</label>
                        <input type="text" class="form-control" id="tipo_de_avaliacao" name="tipo_de_avaliacao" maxlength="100" value="{{ old('tipo_de_avaliacao', $avaliacao->tipo_de_avaliacao) }}">
                    </div>
                    <!-- Aluno -->
                    <div class="mb-3">
                        <label for="aluno_id" class="form-label">Aluno</label>
                        <select class="form-control" id="aluno_id" name="aluno_id">
                            <option value="">Selecione um aluno</option>
                            @foreach($alunos as $aluno)
                                <option value="{{ $aluno->id }}" {{ $avaliacao->aluno_id == $aluno->id ? 'selected' : '' }}>{{ $aluno->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Professor -->
                    <div class="mb-3">
                        <label for="professor_id" class="form-label">Professor</label>
                        <select class="form-control" id="professor_id" name="professor_id">
                            <option value="">Selecione um professor</option>
                            @foreach($professores as $professor)
                                <option value="{{ $professor->id }}" {{ $avaliacao->professor_id == $professor->id ? 'selected' : '' }}>{{ $professor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Data -->
                    <div class="mb-3">
                        <label for="data" class="form-label">Data</label>
                        <input type="date" class="form-control" id="data" name="data" value="{{ old('data', $avaliacao->data) }}">
                    </div>
                    <!-- Nota -->
                    <div class="mb-3">
                        <label for="nota" class="form-label">Nota (0 a 10)</label>
                        <input type="number" class="form-control" id="nota" name="nota" step="0.1" min="0" max="10" value="{{ old('nota', $avaliacao->nota) }}">
                    </div>
                    <!-- Descrição -->
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" maxlength="255" rows="4">{{ old('descricao', $avaliacao->descricao) }}</textarea>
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
