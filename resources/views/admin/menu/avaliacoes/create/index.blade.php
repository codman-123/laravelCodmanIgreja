@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp

@extends($extends)
@section('content')
@php $user = auth()->user(); @endphp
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
            <div class="col-md-4">
                <label for="data" class="form-label">Data</label>
                <input type="date" class="form-control" id="data" name="data" value="{{ date('Y-m-d') }}" readonly required>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-12">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" maxlength="255" rows="3" placeholder="Descrição da avaliação (opcional)"></textarea>
            </div>
        </div>

        <!-- Tabela dinâmica de alunos da turma -->
        <div class="row mb-3">
            <div class="col-12">
                <div id="alunos-turma-table-container">
                    <div class="alert alert-info">
                        Selecione uma turma para ver os alunos e inserir as notas.
                    </div>
                </div>
            </div>
        </div>

        <!-- Esconder sede, município e província para secretário -->
        @if($user->nivel_acesso_id != 2)
            <div class="col-md-4">
                <label for="sede_id" class="form-label">Sede</label>
                <select class="form-select" id="sede_id" name="sede_id">
                    @foreach($sedes as $sede)
                        <option value="{{ $sede->id }}" {{ $user->sede_id == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                    @endforeach
                </select>
            </div>
            <!-- município e província -->
        @endif

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="1" selected>Ativo</option>
                    <option value="0">Inativo</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <button type="submit" class="btn btn-success" id="btnSubmit" disabled>
                    <i class="fas fa-save me-2"></i>Salvar Avaliações
                </button>
                <a href="{{ route('admin.menu.avaliacao.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Cancelar
                </a>
            </div>
        </div>
    </form>
</div>

<script>
function renderAlunosTable(alunos) {
    if (!alunos || alunos.length === 0) {
        return '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Nenhum aluno encontrado nesta turma.</div>';
    }
    
    let html = `
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Alunos da Turma (${alunos.length})</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="60%">Aluno</th>
                            <th width="40%">Nota (0-20)</th>
                        </tr>
                    </thead>
                    <tbody>`;
    
    alunos.forEach(aluno => {
        html += `<tr>
            <td>
                <input type='hidden' name='alunos_ids[]' value='${aluno.id}'>
                <strong>${aluno.name} ${aluno.sobrenome}</strong>
            </td>
            <td>
                <input type='number' step='0.01' min='0' max='20' class='form-control nota-aluno' 
                       name='notas[${aluno.id}]' data-aluno-id='${aluno.id}' 
                       placeholder='0.00' required>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div></div>';
    return html;
}

document.getElementById('turma_id').addEventListener('change', function() {
    const turmaId = this.value;
    const container = document.getElementById('alunos-turma-table-container');
    const btnSubmit = document.getElementById('btnSubmit');
    
    if (turmaId) {
        container.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-2">Carregando alunos...</p></div>';
        
        fetch(`/admin/menu/avaliacoes/turma/${turmaId}/alunos`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro ao carregar alunos');
                }
                return response.json();
            })
            .then(data => {
                if (data.alunos && data.alunos.length > 0) {
                    container.innerHTML = renderAlunosTable(data.alunos);
                    btnSubmit.disabled = false;
                    
                    // Adicionar validação de notas
                    document.querySelectorAll('.nota-aluno').forEach(input => {
                        input.addEventListener('input', function() {
                            const valor = parseFloat(this.value);
                            if (this.value === '') {
                                this.style.backgroundColor = '';
                                this.style.borderColor = '';
                            } else if (valor >= 0 && valor <= 20) {
                                if (valor >= 10) {
                                    this.style.backgroundColor = '#d4edda';
                                    this.style.borderColor = '#28a745';
                                } else {
                                    this.style.backgroundColor = '#f8d7da';
                                    this.style.borderColor = '#dc3545';
                                }
                            } else {
                                this.style.backgroundColor = '#fff3cd';
                                this.style.borderColor = '#ffc107';
                            }
                        });
                    });
                } else {
                    container.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Nenhum aluno encontrado nesta turma.</div>';
                    btnSubmit.disabled = true;
                }
            })
            .catch(error => {
                container.innerHTML = `<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>Erro ao carregar alunos: ${error.message}</div>`;
                btnSubmit.disabled = true;
            });
    } else {
        container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Selecione uma turma para ver os alunos e inserir as notas.</div>';
        btnSubmit.disabled = true;
    }
});

// Validação do formulário
document.getElementById('formAvaliacao').addEventListener('submit', function(e) {
    const turmaId = document.getElementById('turma_id').value;
    const tipoAvaliacao = document.getElementById('tipo_de_avaliacao').value;
    const data = document.getElementById('data').value;
    
    if (!turmaId || !tipoAvaliacao || !data) {
        e.preventDefault();
        alert('Por favor, preencha todos os campos obrigatórios.');
        return false;
    }
    
    const notas = document.querySelectorAll('.nota-aluno');
    let notasPreenchidas = 0;
    
    notas.forEach(nota => {
        if (nota.value !== '') {
            notasPreenchidas++;
        }
    });
    
    if (notasPreenchidas === 0) {
        e.preventDefault();
        alert('Por favor, insira pelo menos uma nota.');
        return false;
    }

    var dataAvaliacao = document.getElementById('data').value;
    var hoje = new Date().toISOString().slice(0, 10);
    if (dataAvaliacao !== hoje) {
        e.preventDefault();
        alert('Só é permitido avaliar na data de hoje!');
        return false;
    }
});
</script>
@if(session('error_alert'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: @json(session('error_alert')),
            });
        });
    </script>
@endif
@endsection

