@extends('admin.layout')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-success fw-bold">Nova Avaliação</h2>
    <form id="formAvaliacao" method="POST" action="{{ route('admin.menu.avaliacao.storeMultiple') }}">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="turma_id" class="form-label">Turma</label>
                <select class="form-select" id="turma_id" name="turma_id" required>
                    <option value="" disabled selected>Selecione a turma</option>
                    @foreach($turmas as $turma)
                        <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="tipo_de_avaliacao" class="form-label">Tipo de Avaliação</label>
                <select class="form-select" id="tipo_de_avaliacao" name="tipo_de_avaliacao" required>
                    <option value="" disabled selected>Selecione o tipo</option>
                    @foreach($tiposAvaliacao as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <!-- Tabela dinâmica de alunos da turma -->
        <div class="row mb-3">
            <div class="col-12">
                <div id="alunos-turma-table-container"></div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="data" class="form-label">Data</label>
                <input type="date" class="form-control" id="data" name="data" required>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="1" selected>Ativo</option>
                    <option value="0">Inativo</option>
                </select>
            </div>
            <div class="col-md-4">
                <!-- Campo vazio -->
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" maxlength="255" rows="4"></textarea>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="aluno_nome_2" class="form-label">Aluno</label>
                <input type="text" class="form-control" id="aluno_nome_2" readonly>
            </div>
            <div class="col-md-6">
                <label for="nota" class="form-label">Nota</label>
                <input type="number" step="0.01" min="0" max="20" class="form-control" id="nota" name="nota" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('admin.menu.avaliacao.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
function renderAlunosTable(alunos) {
    if (!alunos || alunos.length === 0) {
        return '<div class="alert alert-warning">Nenhum aluno encontrado nesta turma.</div>';
    }
    let html = '<table class="table table-bordered"><thead><tr><th>Aluno</th><th>Nota</th></tr></thead><tbody>';
    alunos.forEach(aluno => {
        html += `<tr>
            <td>
                <input type='hidden' name='alunos_ids[]' value='${aluno.id}'>
                ${aluno.name} ${aluno.sobrenome}
            </td>
            <td>
                <input type='number' step='0.01' min='0' max='20' class='form-control nota-aluno' name='notas[${aluno.id}]' data-aluno-id='${aluno.id}' required>
            </td>
        </tr>`;
    });
    html += '</tbody></table>';
    return html;
}

document.getElementById('turma_id').addEventListener('change', function() {
    const turmaId = this.value;
    const alunoNomeInput = document.getElementById('aluno_nome_2');
    const notaInput = document.getElementById('nota');
    alunoNomeInput.value = '';
    notaInput.value = '';
    if (turmaId) {
        fetch(`/admin/menu/avaliacoes/turma/${turmaId}/alunos`)
            .then(response => response.json())
            .then(data => {
                if (data.alunos && data.alunos.length > 0) {
                    alunoNomeInput.value = `${data.alunos[0].name} ${data.alunos[0].sobrenome}`;
                } else {
                    alunoNomeInput.value = 'Nenhum aluno encontrado nesta turma';
                }
            })
            .catch(error => {
                alunoNomeInput.value = 'Erro ao carregar alunos';
            });
    } else {
        alunoNomeInput.value = '';
        notaInput.value = '';
    }
});
// Cor dinâmica para o campo nota
const notaInput = document.getElementById('nota');
notaInput.addEventListener('input', function() {
    if (this.value === '') {
        this.style.backgroundColor = '';
    } else if (parseFloat(this.value) > 10) {
        this.style.backgroundColor = '#007bff22'; // azul claro
    } else {
        this.style.backgroundColor = '#ff000022'; // vermelho claro
    }
});
</script>
@endsection

