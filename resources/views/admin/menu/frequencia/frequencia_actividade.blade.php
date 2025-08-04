@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp
@extends($extends)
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
                <div class="row mb-3">
                    <div class="col-md-3 mb-3">
                        <label for="dia_semana" class="form-label">Dia da Semana</label>
                        <input type="text" class="form-control" id="dia_semana" name="dia_semana" value="" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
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
                    <div class="col-md-3 mb-3">
                        <label for="actividade_id" class="form-label">Atividade</label>
                        <select class="form-select" id="actividade_id" name="actividade_id" required>
                            <option value="" selected>Selecione uma atividade</option>
                            @foreach ($actividades as $atividade)
                                <option value="{{ $atividade->id }}">{{ $atividade->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio" required readonly>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3 mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="hora_inicio" class="form-label">Hora Início</label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="hora_fim" class="form-label">Hora Fim</label>
                        <input type="time" class="form-control" id="hora_fim" name="hora_fim" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control" id="observacoes" name="observacoes" rows="1"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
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
                                    <tr><td colspan="3" class="text-center">Nenhum aluno encontrado</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                                    <tr><td colspan="3" class="text-center">Nenhum professor encontrado</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6>Membros da Sede</h6>
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all-membros"></th>
                                        <th>Nome</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="membros-atividade-tbody">
                                    <tr><td colspan="3" class="text-center">Nenhum membro encontrado</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Marcar Presenças</button>
                    <button type="button" class="btn btn-primary" id="btn-gerar-relatorio-atividade" disabled>Gerar Relatório PDF</button>
                </div>
            </form>
        @endif
    </div>
</div>
@endSection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Inicializar Select2 nos selects de atividade e sede (se existir)
    if ($('#actividade_id').length) {
        $('#actividade_id').select2({ width: '100%' });
    }
    if ($('#sede_id_atividade').length && $('#sede_id_atividade').is('select')) {
        $('#sede_id_atividade').select2({ width: '100%' });
    }
});
function carregarUsuariosAtividade() {
    console.log('carregarUsuariosAtividade chamada');
    var sedeId = document.getElementById('sede_id_atividade').value;
    var atividadeId = document.getElementById('actividade_id').value;
    console.log('sedeId:', sedeId, 'atividadeId:', atividadeId);
    if (!sedeId || !atividadeId) return;
    fetch('/admin/menu/frequencia-actividade/usuarios?sede_id=' + sedeId + '&actividade_id=' + atividadeId)
        .then(response => response.json())
        .then(data => {
            console.log('Dados recebidos:', data);
            // Alunos
            let alunosTbody = document.getElementById('alunos-atividade-tbody');
            alunosTbody.innerHTML = '';
            if (data.alunos.length === 0) {
                alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum aluno encontrado</td></tr>';
            } else {
                data.alunos.forEach(aluno => {
                    let disabled = aluno.tem_presenca ? 'disabled class="disabled-checkbox" title="Presença já registrada para esta atividade"' : '';
                    alunosTbody.innerHTML += `<tr>
                        <td><input type='checkbox' class='aluno-checkbox' name='alunos[]' value='${aluno.id}' ${disabled}></td>
                        <td>${aluno.name} ${aluno.sobrenome} ${aluno.tem_presenca ? '<span class="tooltip-text">(Presença já registrada)</span>' : ''}</td>
                        <td>
                            <select class='form-select form-select-sm' name='status_aluno[${aluno.id}]' ${disabled}>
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
                    let disabled = prof.tem_presenca ? 'disabled class="disabled-checkbox" title="Presença já registrada para esta atividade"' : '';
                    professoresTbody.innerHTML += `<tr>
                        <td><input type='checkbox' class='prof-checkbox' name='professores[]' value='${prof.id}' ${disabled}></td>
                        <td>${prof.name} ${prof.sobrenome} ${prof.tem_presenca ? '<span class="tooltip-text">(Presença já registrada)</span>' : ''}</td>
                        <td>
                            <select class='form-select form-select-sm' name='status_prof[${prof.id}]' ${disabled}>
                                <option value="Presente">Presente</option>
                                <option value="Ausente">Ausente</option>
                            </select>
                        </td>
                    </tr>`;
                });
            }
            // Membros
            let membrosTbody = document.getElementById('membros-atividade-tbody');
            membrosTbody.innerHTML = '';
            if (data.membros.length === 0) {
                membrosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum membro encontrado</td></tr>';
            } else {
                data.membros.forEach(membro => {
                    let disabled = membro.tem_presenca ? 'disabled class="disabled-checkbox" title="Presença já registrada para esta atividade"' : '';
                    membrosTbody.innerHTML += `<tr>
                        <td><input type='checkbox' class='membro-checkbox' name='membros[]' value='${membro.id}' ${disabled}></td>
                        <td>${membro.name} ${membro.sobrenome} ${membro.tem_presenca ? '<span class="tooltip-text">(Presença já registrada)</span>' : ''}</td>
                        <td>
                            <select class='form-select form-select-sm' name='status_membro[${membro.id}]' ${disabled}>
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
    var btnRelatorio = document.getElementById('btn-gerar-relatorio-atividade');
    var diaSemanaInput = document.getElementById('dia_semana');

    // Sempre carregar usuários ao carregar a página, mesmo para secretário
    carregarUsuariosAtividade();
    if (sedeSelect) {
        sedeSelect.addEventListener('change', carregarUsuariosAtividade);
    }
    if (actividadeSelect) {
        actividadeSelect.addEventListener('change', carregarUsuariosAtividade);
    }
    // Select all checkboxes
    document.getElementById('select-all-alunos').addEventListener('change', function() {
        document.querySelectorAll('.aluno-checkbox').forEach(cb => cb.checked = this.checked);
    });
    document.getElementById('select-all-professores').addEventListener('change', function() {
        document.querySelectorAll('.prof-checkbox').forEach(cb => cb.checked = this.checked);
    });
    document.getElementById('select-all-membros').addEventListener('change', function() {
        document.querySelectorAll('.membro-checkbox').forEach(cb => cb.checked = this.checked);
    });

    // Preencher datas/horas da atividade ao selecionar
    if (actividadeSelect) {
        actividadeSelect.addEventListener('change', function() {
            var id = this.value;
            if (!id) return;
            fetch('/admin/menu/frequencia-actividade/atividade/' + id + '/dados')
                .then(response => response.json())
                .then(data => {
                    if (data.data_inicio) {
                        dataInicioInput.value = data.data_inicio;
                        // Atualizar dia da semana automaticamente
                        const dias = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
                        const d = new Date(data.data_inicio);
                        if (!isNaN(d.getTime())) {
                            diaSemanaInput.value = dias[d.getDay()];
                        } else {
                            diaSemanaInput.value = '';
                        }
                    }
                    if (data.data_fim) dataFimInput.value = data.data_fim;
                    if (data.horario_inicio) horaInicioInput.value = data.horario_inicio.substring(0,5);
                    if (data.horario_fim) horaFimInput.value = data.horario_fim.substring(0,5);
                });
        });
    }

    // SUBMIT: só envia status dos selecionados e mostra feedback
    document.getElementById('form-frequencia-actividade').addEventListener('submit', function(e) {
        // Validação: só pode marcar presença no mesmo dia da atividade
        var dataInicio = document.getElementById('data_inicio').value;
        var hoje = new Date();
        var hojeStr = hoje.toISOString().slice(0, 10);
        if (dataInicio !== hojeStr) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Data inválida',
                text: 'Só é permitido marcar presença no próprio dia da atividade!'
            });
            return false;
        }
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
        document.querySelectorAll('.membro-checkbox').forEach(cb => {
            if (!cb.checked) {
                let select = cb.closest('tr').querySelector('select[name^="status_membro"]');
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

    // Ativar/Desativar botão de relatório
    var atividadeSelect = document.getElementById('actividade_id');
    var btnRelatorio = document.getElementById('btn-gerar-relatorio-atividade');
    function toggleBtnRelatorio() {
        btnRelatorio.disabled = !atividadeSelect.value;
        btnRelatorio.setAttribute('data-atividade', atividadeSelect.value);
    }
    if (atividadeSelect) {
        atividadeSelect.addEventListener('change', toggleBtnRelatorio);
        toggleBtnRelatorio(); // garantir estado inicial
    }
    btnRelatorio.addEventListener('click', function() {
        var atividadeId = this.getAttribute('data-atividade');
        if (atividadeId) {
            window.open('/admin/menu/frequencia-actividade/atividade/' + atividadeId + '/relatorio', '_blank');
        }
    });
});
</script>
@endpush