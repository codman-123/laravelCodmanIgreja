@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp

@extends($extends)
@section('title', 'Dashboard - Matrícula em Lote')

@section('content')

<div class="row mb-4">
    <div class="col-12">
<<<<<<< HEAD
        <h2 class="text-success fw-bold">Matrícular</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.matricula.index') }}">Matrículas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Matrícula Alunos</li>
=======
        <h2 class="text-success fw-bold">Matrícula em Lote</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.matricula.index') }}">Matrículas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Matrícula em Lote</li>
>>>>>>> morgado_prod_v1
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <!-- Coluna dos Alunos -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Alunos Disponíveis para Matrícula</h5>
                <div class="d-flex align-items-center">
                    <input type="text" class="form-control me-2" id="searchAlunos" placeholder="Pesquisar alunos...">
                    <button class="btn btn-outline-secondary btn-sm" onclick="carregarAlunos()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtros por categoria -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="categoriaFiltro" id="todos" value="todos" checked>
                            <label class="form-check-label" for="todos">
                                Todos os Alunos
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="categoriaFiltro" id="juventudes" value="juventudes">
                            <label class="form-check-label" for="juventudes">
                                Juventudes (5-11 anos)
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="categoriaFiltro" id="manutencao" value="manutencao">
                            <label class="form-check-label" for="manutencao">
                                Manutenção (12+ anos)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Lista de alunos -->
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-hover">
                        <thead class="sticky-top bg-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Nome</th>
                                <th>Idade</th>
                                <th>Curso</th>
                                <th>Email</th>
                                <th>Localização</th>
                            </tr>
                        </thead>
                        <tbody id="listaAlunos">
                            <tr>
                                <td colspan="6" class="text-center">Carregando alunos...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Coluna da Turma -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Selecionar Curso</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="categoriaTurma" class="form-label">Cursos disponíveis</label>
                    <select class="form-select" id="categoriaTurma" onchange="carregarTurmas()">
                        <option value="">Selecione o curso...</option>
                        <option value="juventudes">Juventudes (5-11 anos)</option>
                        <option value="manutencao">Manutenção (12+ anos)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="turma_id" class="form-label">Turma</label>
                    <select class="form-select" id="turma_id" onchange="verificarCapacidade()">
                        <option value="">Selecione uma turma...</option>
                    </select>
                </div>

                <div id="infoTurma" class="alert alert-info" style="display: none;">
                    <h6>Informações da Turma:</h6>
                    <div id="detalhesTurma"></div>
                </div>

                <div class="mb-3">
                    <label for="data_matricula" class="form-label">Data de Matrícula</label>
                    <input type="date" class="form-control" id="data_matricula" value="{{ date('Y-m-d') }}" readonly>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-success" onclick="realizarMatricula()" id="btnMatricular" disabled>
                        <i class="fas fa-user-plus"></i> Matricular Alunos Selecionados
                    </button>
                </div>

                <div id="resultadoMatricula" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 1020;
    }
    
    .aluno-row {
        cursor: pointer;
    }
    
    .aluno-row:hover {
        background-color: #f8f9fa;
    }
    
    .categoria-juventudes {
        background-color: #e3f2fd;
    }
    
    .categoria-manutencao {
        background-color: #f3e5f5;
    }
    
    .categoria-invalido {
        background-color: #ffebee;
    }

    #infoTurma {
        background-color: #d1f7d6 !important; /* verde claro */
        border: 1px solid #198754;
    }
</style>
@endpush

@push('scripts')
<script>
let alunos = [];
let alunosSelecionados = new Set();

$(document).ready(function() {
    carregarAlunos();
    
    // Filtros - busca automática ao mudar
    $('input[name="categoriaFiltro"]').on('change', function() {
        filtrarAlunos();
    });
    
    // Pesquisa - busca automática ao digitar
    $('#searchAlunos').on('input', function() {
        filtrarAlunos();
    });
    
    // Select all
    $('#selectAll').on('change', function() {
        if (this.checked) {
            selecionarTodos();
        } else {
            limparSelecao();
        }
    });
});

function carregarAlunos() {
    $.ajax({
        url: '{{ route("admin.menu.matricula.usuarios-nao-matriculados") }}',
        method: 'GET',
        success: function(response) {
            if (response.success) {
                alunos = response.usuarios;
                filtrarAlunos();
            } else {
                mostrarErro('Erro ao carregar alunos: ' + response.error);
            }
        },
        error: function(xhr, status, error) {
            mostrarErro('Erro na requisição: ' + error);
        }
    });
}

function filtrarAlunos() {
    const categoria = $('input[name="categoriaFiltro"]:checked').val();
    const search = $('#searchAlunos').val().toLowerCase();
    
    let alunosFiltrados = alunos;
    
    // Filtrar por categoria
    if (categoria !== 'todos') {
        alunosFiltrados = alunos.filter(aluno => aluno.categoria === categoria);
    }
    
    // Filtrar por pesquisa
    if (search) {
        alunosFiltrados = alunosFiltrados.filter(aluno => 
            aluno.name.toLowerCase().includes(search) ||
            aluno.sobrenome.toLowerCase().includes(search) ||
            aluno.email.toLowerCase().includes(search)
        );
    }
    
    renderizarAlunos(alunosFiltrados);
}

function renderizarAlunos(alunosParaRenderizar) {
    const tbody = $('#listaAlunos');
    tbody.empty();
    
    if (alunosParaRenderizar.length === 0) {
        tbody.append('<tr><td colspan="6" class="text-center">Nenhum aluno encontrado</td></tr>');
        return;
    }
    
    alunosParaRenderizar.forEach(function(aluno) {
        const isSelected = alunosSelecionados.has(aluno.id);
        const categoriaClass = 'categoria-' + aluno.categoria;
        
        const row = `
            <tr class="aluno-row ${categoriaClass}" data-aluno-id="${aluno.id}">
                <td>
                    <input type="checkbox" class="form-check-input aluno-checkbox" 
                           value="${aluno.id}" ${isSelected ? 'checked' : ''} 
                           onchange="toggleAluno(${aluno.id}, this.checked)">
                </td>
                <td>${aluno.name} ${aluno.sobrenome}</td>
                <td>${aluno.idade} anos</td>
                <td>
                    <span class="badge ${getCategoriaBadgeClass(aluno.categoria)}">
                        ${getCategoriaLabel(aluno.categoria)}
                    </span>
                </td>
                <td>${aluno.email}</td>
                <td>${aluno.municipio}, ${aluno.provincia}</td>
            </tr>
        `;
        tbody.append(row);
    });
    
    atualizarContador();
}

function getCategoriaBadgeClass(categoria) {
    switch(categoria) {
        case 'juventudes': return 'bg-primary';
        case 'manutencao': return 'bg-success';
        case 'invalido': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function getCategoriaLabel(categoria) {
    switch(categoria) {
        case 'juventudes': return 'Juventudes';
        case 'manutencao': return 'Manutenção';
        case 'invalido': return 'Idade Inválida';
        default: return 'Desconhecido';
    }
}

function toggleAluno(alunoId, checked) {
    if (checked) {
        alunosSelecionados.add(alunoId);
        // Seleção automática de categoria baseada na idade
        const aluno = alunos.find(a => a.id === alunoId);
        if (aluno) {
            if (aluno.idade >= 5 && aluno.idade <= 11) {
                $('#categoriaTurma').val('juventudes').trigger('change');
            } else if (aluno.idade >= 12) {
                $('#categoriaTurma').val('manutencao').trigger('change');
            }
        }
    } else {
        alunosSelecionados.delete(alunoId);
    }
    atualizarContador();
}

function selecionarTodos() {
    const categoria = $('input[name="categoriaFiltro"]:checked').val();
    const search = $('#searchAlunos').val().toLowerCase();
    
    let alunosParaSelecionar = alunos;
    
    if (categoria !== 'todos') {
        alunosParaSelecionar = alunos.filter(aluno => aluno.categoria === categoria);
    }
    
    if (search) {
        alunosParaSelecionar = alunosParaSelecionar.filter(aluno => 
            aluno.name.toLowerCase().includes(search) ||
            aluno.sobrenome.toLowerCase().includes(search) ||
            aluno.email.toLowerCase().includes(search)
        );
    }
    
    alunosParaSelecionar.forEach(aluno => alunosSelecionados.add(aluno.id));
    $('.aluno-checkbox').prop('checked', true);
    atualizarContador();
    
    // Seleção automática de categoria baseada na idade dos alunos selecionados
    if (alunosParaSelecionar.length > 0) {
        const todosJuventudes = alunosParaSelecionar.every(aluno => aluno.idade >= 5 && aluno.idade <= 11);
        const todosManutencao = alunosParaSelecionar.every(aluno => aluno.idade >= 12);
        
        if (todosJuventudes) {
            $('#categoriaTurma').val('juventudes').trigger('change');
        } else if (todosManutencao) {
            $('#categoriaTurma').val('manutencao').trigger('change');
        }
    }
}

function limparSelecao() {
    alunosSelecionados.clear();
    $('.aluno-checkbox').prop('checked', false);
    $('#selectAll').prop('checked', false);
    atualizarContador();
}

function carregarTurmas() {
    const categoria = $('#categoriaTurma').val();
    if (!categoria) {
        $('#turma_id').empty().append('<option value="">Selecione uma turma...</option>');
        return;
    }
    
    $.ajax({
        url: '{{ route("admin.menu.matricula.turmas-por-categoria") }}',
        method: 'GET',
        data: { categoria: categoria },
        success: function(response) {
            if (response.success) {
                const select = $('#turma_id');
                select.empty().append('<option value="">Selecione uma turma...</option>');
                
                response.turmas.forEach(function(turma) {
                    const option = $('<option></option>')
                        .val(turma.id)
                        .text(`${turma.nome} - ${turma.submodulo} (${turma.modulo}) - ${turma.vagas_disponiveis}/${turma.capacidade} vagas`)
                        .data(turma);
                    select.append(option);
                });
            } else {
                mostrarErro('Erro ao carregar turmas: ' + response.error);
            }
        },
        error: function(xhr, status, error) {
            mostrarErro('Erro na requisição: ' + error);
        }
    });
}

function verificarCapacidade() {
    const turmaId = $('#turma_id').val();
    if (!turmaId) {
        $('#infoTurma').hide();
        return;
    }
    
    const selectedOption = $('#turma_id option:selected');
    const turmaData = selectedOption.data();
    
    const info = $('#infoTurma');
    const detalhes = $('#detalhesTurma');
    
    detalhes.html(`
        <p><strong>Turma:</strong> ${turmaData.nome}</p>
        <p><strong>Submódulo:</strong> ${turmaData.submodulo}</p>
        <p><strong>Módulo:</strong> ${turmaData.modulo}</p>
        <p><strong>Capacidade:</strong> ${turmaData.capacidade} alunos</p>
        <p><strong>Matriculados:</strong> ${turmaData.matriculas_ativas} alunos</p>
        <p><strong>Vagas disponíveis:</strong> ${turmaData.vagas_disponiveis} alunos</p>
        <p><strong>Sede:</strong> ${turmaData.sede}</p>
    `);
    
    info.show();
    atualizarContador();
}

function atualizarContador() {
    const quantidadeSelecionados = alunosSelecionados.size;
    const turmaId = $('#turma_id').val();
    
    if (turmaId) {
        const selectedOption = $('#turma_id option:selected');
        const turmaData = selectedOption.data();
        const vagasDisponiveis = turmaData.vagas_disponiveis;
        
        if (quantidadeSelecionados > vagasDisponiveis) {
            $('#btnMatricular').prop('disabled', true).html(
                `<i class="fas fa-exclamation-triangle"></i> Muitos alunos selecionados (${quantidadeSelecionados}/${vagasDisponiveis})`
            );
        } else {
            $('#btnMatricular').prop('disabled', false).html(
                `<i class="fas fa-user-plus"></i> Matricular ${quantidadeSelecionados} alunos`
            );
        }
    } else {
        $('#btnMatricular').prop('disabled', true).html(
            `<i class="fas fa-user-plus"></i> Selecione uma turma`
        );
    }
}

function realizarMatricula() {
    const turmaId = $('#turma_id').val();
    const dataMatricula = $('#data_matricula').val();
    const alunosArray = Array.from(alunosSelecionados);
    
    if (!turmaId) {
        mostrarErro('Selecione uma turma');
        return;
    }
    
    if (alunosArray.length === 0) {
        mostrarErro('Selecione pelo menos um aluno');
        return;
    }
    
    $('#btnMatricular').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processando...');
    
    $.ajax({
        url: '{{ route("admin.menu.matricula.matricular-em-lote") }}',
        method: 'POST',
        data: {
            alunos: alunosArray,
            turma_id: turmaId,
            data_matricula: dataMatricula,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                mostrarSucesso(response.message);
                limparSelecao();
                carregarAlunos();
                carregarTurmas();
            } else {
                mostrarErro(response.error);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            const error = response ? response.error : 'Erro ao realizar matrícula';
            mostrarErro(error);
        },
        complete: function() {
            $('#btnMatricular').prop('disabled', false).html('<i class="fas fa-user-plus"></i> Matricular Alunos Selecionados');
        }
    });
}

function mostrarSucesso(mensagem) {
    Swal.fire({
        icon: 'success',
        title: 'Sucesso!',
        text: mensagem,
        timer: 1500,
        showConfirmButton: false
    });
}

function mostrarErro(mensagem) {
    Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: mensagem
    });
}
</script>
@endpush 