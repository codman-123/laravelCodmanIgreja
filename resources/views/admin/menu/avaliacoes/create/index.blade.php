<div class="modal fade" id="modalCreateAvaliacao" tabindex="-1" aria-labelledby="modalCreateAvaliacaoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success fw-bold" id="modalCreateAvaliacaoLabel">Nova Avaliação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <form id="formAvaliacao" method="POST" action="{{ route('admin.menu.avaliacao.store') }}">
                @csrf
                <div class="modal-body">
                    <!-- Disciplina -->
                    <div class="mb-3">
                        <label for="disciplina_id" class="form-label">Disciplina</label>
                        <select class="form-control select2" id="disciplina_id" name="disciplina_id" required>
                            <option value="">Selecione uma disciplina</option>
                            @foreach($disciplinas as $disciplina)
                                <option value="{{ $disciplina->id }}">{{ $disciplina->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Tipo de Avaliação -->
                    <div class="mb-3">
                        <label for="tipo_de_avaliacao" class="form-label">Tipo de Avaliação</label>
                        <input type="text" class="form-control" id="tipo_de_avaliacao" name="tipo_de_avaliacao" maxlength="100" required>
                    </div>
                    <!-- Aluno -->
                    <div class="mb-3">
                        <label for="aluno_id" class="form-label">Aluno</label>
                        <select class="form-control select2" id="aluno_id" name="aluno_id" required>
                            <option value="">Selecione um aluno</option>
                            @foreach($alunos as $aluno)
                                <option value="{{ $aluno->id }}">{{ $aluno->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Professor -->
                    <div class="mb-3">
                        <label for="professor_id" class="form-label">Professor</label>
                        <select class="form-control select2" id="professor_id" name="professor_id" required>
                            <option value="">Selecione um professor</option>
                            @foreach($professores as $professor)
                                <option value="{{ $professor->id }}">{{ $professor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Data -->
                    <div class="mb-3">
                        <label for="data" class="form-label">Data</label>
                        <input type="date" class="form-control" id="data" name="data" required>
                    </div>
                    <!-- Nota -->
                    <div class="mb-3">
                        <label for="nota" class="form-label">Nota (0 a 20)</label>
                        <input type="number" class="form-control" id="nota" name="nota" step="0.1" min="0" max="10" required>
                    </div>
                    <!-- Descrição -->
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" maxlength="255" rows="4"></textarea>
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
<script>
    $(document).ready(function() {
        // Inicializa Select2 nos selects do modal
        $('.select2').select2({
            dropdownParent: $('#modalCreateAvaliacao'),
            width: '100%',
            placeholder: 'Selecione',
            language: 'pt-BR'
        });

        // Ação do botão de busca (fora do modal)
        $('#searchButton').click(function() {
            var searchValue = $('#searchInput').val();
            var searchType = $('#searchType').val();
            var url = "{{ route('admin.menu.avaliacao.index') }}";

            if (searchValue) {
                url += "?search=" + encodeURIComponent(searchValue) + "&type=" + encodeURIComponent(searchType);
            }
            window.location.href = url;
        });
    });
</script>
