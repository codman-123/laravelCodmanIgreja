@extends('admin.layout')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-success fw-bold">Nova Avaliação</h2>
    <form id="formAvaliacao" method="POST" action="{{ route('admin.menu.avaliacao.store') }}">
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
                <input type="number" step="0.01" min="0" max="10" class="form-control" id="nota" name="nota" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('admin.menu.avaliacao.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
document.getElementById('turma_id').addEventListener('change', function() {
    const turmaId = this.value;
    const alunoNomeInput = document.getElementById('aluno_nome');
    const alunoNomeInput2 = document.getElementById('aluno_nome_2');
    const alunoIdInput = document.getElementById('aluno_id');

    if (turmaId) {
        // Buscar alunos da turma selecionada
        fetch(`/admin/menu/avaliacoes/turma/${turmaId}/alunos`)
            .then(response => response.json())
            .then(data => {
                if (data.alunos && data.alunos.length > 0) {
                    const aluno = data.alunos[0]; // Pegar o primeiro aluno
                    const nomeCompleto = `${aluno.name} ${aluno.sobrenome}`;
                    alunoNomeInput.value = nomeCompleto;
                    alunoNomeInput2.value = nomeCompleto;
                    alunoIdInput.value = aluno.id;
                } else {
                    const mensagem = 'Nenhum aluno encontrado nesta turma';
                    alunoNomeInput.value = mensagem;
                    alunoNomeInput2.value = mensagem;
                    alunoIdInput.value = '';
                }
            })
            .catch(error => {
                console.error('Erro ao buscar alunos:', error);
                const mensagem = 'Erro ao carregar alunos';
                alunoNomeInput.value = mensagem;
                alunoNomeInput2.value = mensagem;
                alunoIdInput.value = '';
            });
    } else {
        alunoNomeInput.value = '';
        alunoNomeInput2.value = '';
        alunoIdInput.value = '';
    }
});
</script>
@endsection
