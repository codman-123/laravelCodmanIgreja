@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp
@extends($extends)
@section('title', 'Dashboard - Presenças')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Presenças</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.frequencia.index') }}">Presenças</a></li>
                
                @cannot('professor')
                    <li class="breadcrumb-item"><a href="{{ route('admin.menu.frequencia_actividade.index') }}">Atividades</a></li>
                @endcannot
            </ol>
        </nav>
    </div>
</div>


@php $user = auth()->user(); @endphp
    @if($user->nivel_acesso_id == 1 || $user->nivel_acesso_id == 2)
@endif

<!-- Formulário de Marcação de Presença em Massa -->
<div class="card mb-4">
    <div class="card-header">
        <h5>Gerenciar Presença em Massa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.menu.frequencia.storeMultiple') }}" method="POST" id="form-presenca-massa">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="turma_id_mass" class="form-label">Turma</label>
                    <select class="form-select" id="turma_id_mass" name="turma_id" required>
                        <option value="" disabled selected>Selecione uma turma</option>
                        @foreach ($turmas as $turma)
                            <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                        @endforeach
                    </select>
                    @error('turma_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    @if($user->nivel_acesso_id == 3)
                        <label for="data_aula_mass" class="form-label">Dia da Aula</label>
                        <input type="date" class="form-control" id="data_aula_mass" name="data" value="{{ date('Y-m-d') }}" required>
                        <input type="hidden" name="sede_id" value="{{ $user->sede_id }}">
                    @elseif($user->nivel_acesso_id == 2)
                        <label for="data_aula_mass" class="form-label">Dia da Aula</label>
                        <input type="date" class="form-control" id="data_aula_mass" name="data" value="{{ date('Y-m-d') }}" required>
                        <input type="hidden" name="sede_id" value="{{ $user->sede_id }}">
                    @else
                        <label for="sede_id_mass" class="form-label">Sede</label>
                        <select class="form-select" id="sede_id_mass" name="sede_id" required>
                            <option value="" disabled selected>Selecione uma sede</option>
                            @foreach ($sedes as $sede)
                                <option value="{{ $sede->id }}">{{ $sede->nome }}</option>
                            @endforeach
                        </select>
                        @error('sede_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                @if($user->nivel_acesso_id != 3 && $user->nivel_acesso_id != 2)
                <div class="col-md-4 mb-3">
                    <label for="data_mass" class="form-label">Dia de aula</label>
                    <input type="date" class="form-control" id="data_mass" name="data" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" readonly required>
                    @error('data')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                @endif
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="hora_entrada_mass" class="form-label">Hora Entrada</label>
                    <input type="time" class="form-control" id="hora_entrada_mass" name="hora_entrada" required>
                    @error('hora_entrada')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_saida_mass" class="form-label">Hora Saída</label>
                    <input type="time" class="form-control" id="hora_saida_mass" name="hora_saida" required>
                    @error('hora_saida')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    @error('alunos')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="table-responsive">
                <div id="error-message" class="text-danger" style="display: none;"></div>
                <table class="table table-hover" id="alunos-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all-alunos"></th>
                            <th>Aluno</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="alunos-tbody">
                        <tr>
                            <td colspan="3" class="text-center">Selecione uma turma</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Marcar Presenças</button>
                <button type="button" class="btn btn-primary" id="btn-gerar-relatorio" disabled>Gerar Relatório PDF</button>
            </div>
        </form>
    </div>
</div>

{{-- Remover botão amarelo e bloco de atividades --}}
{{-- @include('admin.menu.frequencia.frequencia_actividade') --}}

@endsection

@push('styles')
<style>
    .action-dropdown .dropdown-menu {
        min-width: 120px;
    }
    .action-dropdown .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: inherit;
        border: 1px solid #dee2e6;
        transition: background-color 0.3s ease;
    }
    .action-dropdown .btn-icon:hover {
        background-color: #e9ecef;
    }
    .action-dropdown .dropdown-item {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    .table th {
        font-weight: bold;
        color: #333;
    }
    .badge {
        font-weight: 500;
        padding: 0.4em 0.8em;
    }
    .disabled-checkbox {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .tooltip-text {
        font-size: 0.9rem;
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const turmaSelect = document.getElementById('turma_id_mass');
    const alunosTbody = document.getElementById('alunos-tbody');
    const selectAllCheckbox = document.getElementById('select-all-alunos');
    const formPresenca = document.getElementById('form-presenca-massa');
    const errorMessage = document.getElementById('error-message');
    const btnRelatorio = document.getElementById('btn-gerar-relatorio');
    btnRelatorio.disabled = true;

    // Event listener for turma selection
    turmaSelect.addEventListener('change', function() {
        const turmaId = this.value;
        if (turmaId) {
            console.log('Buscando alunos para turma ID:', turmaId);
            // Generate the route URL with turma_id
            const routeUrl = '{{ route("admin.menu.frequencia.alunos-por-turma", ["turma_id" => ":turma_id"]) }}'.replace(':turma_id', turmaId);
            fetch(routeUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                console.log('Resposta do servidor:', response);
                if (!response.ok) {
                    throw new Error(`Erro: ${response.status} - ${response.statusText || 'Sem mensagem'}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Dados recebidos:', data);
                alunosTbody.innerHTML = '';
                errorMessage.style.display = 'none';
                if (data.error) {
                    errorMessage.textContent = data.error;
                    errorMessage.style.display = 'block';
                } else if (data.length === 0) {
                    alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Nenhum aluno encontrado</td></tr>';
                } else {
                    data.forEach(aluno => {
                        const isDisabled = aluno.has_frequencia ? 'disabled class="disabled-checkbox"' : '';
                        const tooltip = aluno.has_frequencia ? 'title="Presença já registrada para hoje"' : '';
                        alunosTbody.innerHTML += `
                            <tr>
                                <td>
                                    <input type="checkbox" name="alunos[${aluno.id}][selected]" value="1" ${isDisabled} ${tooltip}>
                                </td>
                                <td>${aluno.name} ${aluno.sobrenome} ${aluno.has_frequencia ? '<span class="tooltip-text">(Presença já registrada)</span>' : ''}</td>
                                <td>
                                    <select name="alunos[${aluno.id}][status]" class="form-select" ${isDisabled}>
                                        <option value="Presente">Presente</option>
                                        <option value="Ausente">Ausente</option>
                                    </select>
                                </td>
                            </tr>
                        `;
                    });
                }
            })
            .catch(error => {
                console.error('Erro ao carregar alunos:', error);
                errorMessage.textContent = 'Erro ao carregar alunos. Tente novamente.';
                errorMessage.style.display = 'block';
            });
            btnRelatorio.disabled = !turmaId;
            btnRelatorio.setAttribute('data-turma', turmaId);
        } else {
            alunosTbody.innerHTML = '<tr><td colspan="3" class="text-center">Selecione uma turma</td></tr>';
            errorMessage.style.display = 'none';
            btnRelatorio.disabled = true;
        }
    });

    // Select all checkboxes (only those not disabled)
    selectAllCheckbox.addEventListener('change', function() {
        document.querySelectorAll('#alunos-tbody input[type="checkbox"]:not(.disabled-checkbox)').forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Validate form submission
    formPresenca.addEventListener('submit', function(event) {
        const checkboxes = document.querySelectorAll('#alunos-tbody input[type="checkbox"]:checked');
        if (checkboxes.length === 0) {
            event.preventDefault();
            alert('Por favor, selecione pelo menos um aluno sem presença registrada para marcar as presenças.');
        }
    });

    // Event listener for generate report button
    btnRelatorio.addEventListener('click', function() {
        const turmaId = this.getAttribute('data-turma');
        if (turmaId) {
            const url = `{{ url('/admin/menu/frequencias/turma') }}/${turmaId}/relatorio`;
            window.open(url, '_blank');
        }
    });
});
</script>
@endpush
