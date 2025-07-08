@extends('admin.layout')

@section('title', 'Presença em Atividades')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Presença em Atividades</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.frequencia.index') }}">Presenças</a></li>
                <li class="breadcrumb-item active" aria-current="page">Atividades</li>
            </ol>
        </nav>
    </div>
</div>
<div class="card mb-4">
    <div class="card-header">
        <h5>Marcar Presença em Atividades</h5>
    </div>
    <div class="card-body">
        @php $user = auth()->user(); @endphp
        @if($user->nivel_acesso_id == 3)
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Acesso negado',
                        text: 'Professores não podem acessar a marcação de presença em atividades.'
                    });
                });
            </script>
        @else
            <form id="form-frequencia-actividade" method="POST" action="{{ route('admin.menu.frequencia_actividade.store') }}">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="sede_id_atividade" class="form-label">Sede</label>
                        @if($user->nivel_acesso_id == 2)
                            <input type="text" class="form-control" value="{{ $user->sede->nome ?? 'N/A' }}" readonly>
                            <input type="hidden" name="sede_id" id="sede_id_atividade" value="{{ $user->sede_id }}">
                        @else
                            <select class="form-select" id="sede_id_atividade" name="sede_id" required>
                                <option value="" selected>Selecione uma sede</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="actividade_id" class="form-label">Atividade</label>
                        <select class="form-select" id="actividade_id" name="actividade_id" required>
                            <option value="" selected>Selecione uma atividade</option>
                            @foreach ($actividades as $atividade)
                                <option value="{{ $atividade->id }}">{{ $atividade->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="hora_inicio" class="form-label">Hora Início</label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="hora_fim" class="form-label">Hora Fim</label>
                        <input type="time" class="form-control" id="hora_fim" name="hora_fim">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="observacoes" class="form-label">Observações</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="2"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Alunos da Sede</h6>
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all-alunos"></th>
                                        <th>Nome</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="alunos-atividade-tbody">
                                    <tr><td colspan="3" class="text-center">Selecione uma sede</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Professores da Sede</h6>
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all-professores"></th>
                                        <th>Nome</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="professores-atividade-tbody">
                                    <tr><td colspan="3" class="text-center">Selecione uma sede</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Marcar Presenças</button>
                </div>
            </form>
        @endif
    </div>
</div>
@endSection

@push('scripts')
<script>
function carregarUsuariosAtividade() {
    var sedeId = document.getElementById('sede_id_atividade').value;
    if (!sedeId) return;
    fetch('/admin/menu/frequencia-actividade/usuarios?sede_id=' + sedeId)
        .then(response => response.json())
        .then(data => {
            // Alunos
            let alunosTbody = document.getElementById('alunos-atividade-tbody');
            alunosTbody.innerHTML = '';
            if (data.alunos.length === 0) {
                alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum aluno encontrado</td></tr>';
            } else {
                data.alunos.forEach(aluno => {
                    alunosTbody.innerHTML += `<tr>
                        <td><input type='checkbox' class='aluno-checkbox' name='alunos[]' value='${aluno.id}'></td>
                        <td>${aluno.name} ${aluno.sobrenome}</td>
                        <td>
                            <select class='form-select form-select-sm' name='status_aluno[${aluno.id}]'>
                                <option value="Presente">Presente</option>
                                <option value="Ausente">Ausente</option>
                            </select>
                        </td>
                    </tr>`;
                });
            }
            // Professores
            let professoresTbody = document.getElementById('professores-atividade-tbody');
            professoresTbody.innerHTML = '';
            if (data.professores.length === 0) {
                professoresTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum professor encontrado</td></tr>';
            } else {
                data.professores.forEach(prof => {
                    professoresTbody.innerHTML += `<tr>
                        <td><input type='checkbox' class='prof-checkbox' name='professores[]' value='${prof.id}'></td>
                        <td>${prof.name} ${prof.sobrenome}</td>
                        <td>
                            <select class='form-select form-select-sm' name='status_prof[${prof.id}]'>
                                <option value="Presente">Presente</option>
                                <option value="Ausente">Ausente</option>
                            </select>
                        </td>
                    </tr>`;
                });
            }
        });
}

document.addEventListener('DOMContentLoaded', function() {
    var sedeSelect = document.getElementById('sede_id_atividade');
    var actividadeSelect = document.getElementById('actividade_id');
    var dataInicioInput = document.getElementById('data_inicio');
    var dataFimInput = document.getElementById('data_fim');
    var horaInicioInput = document.getElementById('hora_inicio');
    var horaFimInput = document.getElementById('hora_fim');

    if (sedeSelect) {
        sedeSelect.addEventListener('change', carregarUsuariosAtividade);
        if (sedeSelect.value) carregarUsuariosAtividade();
    } else {
        carregarUsuariosAtividade();
    }
    // Select all checkboxes
    document.getElementById('select-all-alunos').addEventListener('change', function() {
        document.querySelectorAll('.aluno-checkbox').forEach(cb => cb.checked = this.checked);
    });
    document.getElementById('select-all-professores').addEventListener('change', function() {
        document.querySelectorAll('.prof-checkbox').forEach(cb => cb.checked = this.checked);
    });

    // Preencher datas/horas da atividade ao selecionar
    if (actividadeSelect) {
        actividadeSelect.addEventListener('change', function() {
            var id = this.value;
            if (!id) return;
            fetch('/admin/menu/frequencia-actividade/atividade/' + id + '/dados')
                .then(response => response.json())
                .then(data => {
                    if (data.data_inicio) dataInicioInput.value = data.data_inicio;
                    if (data.data_fim) dataFimInput.value = data.data_fim;
                    if (data.horario_inicio) horaInicioInput.value = data.horario_inicio.substring(0,5);
                    if (data.horario_fim) horaFimInput.value = data.horario_fim.substring(0,5);
                });
        });
    }

    // SUBMIT: só envia status dos selecionados e mostra feedback
    document.getElementById('form-frequencia-actividade').addEventListener('submit', function(e) {
        // Remover selects de status dos não selecionados
        document.querySelectorAll('.aluno-checkbox').forEach(cb => {
            if (!cb.checked) {
                let select = cb.closest('tr').querySelector('select[name^="status_aluno"]');
                if (select) select.disabled = true;
            }
        });
        document.querySelectorAll('.prof-checkbox').forEach(cb => {
            if (!cb.checked) {
                let select = cb.closest('tr').querySelector('select[name^="status_prof"]');
                if (select) select.disabled = true;
            }
        });
        // AJAX submit para feedback
        e.preventDefault();
        var form = this;
        var formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(r => r.json().catch(() => null))
        .then(data => {
            if (data && data.success) {
                Swal.fire({icon: 'success', title: 'Presenças Actividade marcadas com sucesso'}).then(() => window.location.reload());
            } else if (data && data.error) {
                Swal.fire({icon: 'error', title: 'Erro', text: data.error});
            } else {
                Swal.fire({icon: 'error', title: 'Erro ao marcar presença de actvidade.'});
            }
        })
        .catch(() => Swal.fire({icon: 'error', title: 'Erro ao marcar presença de actvidade.'}));
    });
});
</script>
@endpush 