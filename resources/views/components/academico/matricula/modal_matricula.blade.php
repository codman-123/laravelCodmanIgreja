<!-- Modal for creating a new matrícula -->
<div class="modal fade" id="addMatriculaModal" tabindex="-1" aria-labelledby="addMatriculaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="addMatriculaModalLabel">Nova Matrícula</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Form -->
            <form action="{{ route('admin.menu.matricula.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- First Row: Aluno, Status -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_id" class="form-label">Aluno</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Selecione um aluno...</option>
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="ativo" {{ old('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="inativo" {{ old('status') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Second Row: Turma, Data Matrícula -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="turma_id" class="form-label">Turma</label>
                            <select class="form-select" id="turma_id" name="turma_id" required>
                                <option value="">Selecione uma turma...</option>
                                @foreach ($turmas as $turma)
                                    <option value="{{ $turma->id }}" data-capacidade="{{ $turma->capacidade }}">
                                        {{ $turma->nome }} ({{ $turma->capacidade }} vagas)
                                    </option>
                                @endforeach
                            </select>
                            @error('turma_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <div id="capacidade-info" class="mt-2" style="display: none;">
                                <small class="text-muted">
                                    <span id="matriculas-ativas"></span> / <span id="capacidade-total"></span> vagas ocupadas
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="data_matricula" class="form-label">Data de Matrícula</label>
                            <input type="date" class="form-control" id="data_matricula" name="data_matricula"
                                value="{{ old('data_matricula', date('Y-m-d')) }}">
                            @error('data_matricula')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Third Row: Informações do Aluno -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div id="aluno-info" class="alert alert-info" style="display: none;">
                                <h6>Informações do Aluno:</h6>
                                <div id="aluno-details"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Criar Matrícula</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Carregar usuários não matriculados quando o modal abrir
    $('#addMatriculaModal').on('show.bs.modal', function() {
        carregarUsuariosNaoMatriculados();
    });

    // Verificar capacidade da turma quando selecionada
    $('#turma_id').on('change', function() {
        const turmaId = $(this).val();
        if (turmaId) {
            verificarCapacidadeTurma(turmaId);
        } else {
            $('#capacidade-info').hide();
        }
    });

    // Mostrar informações do aluno quando selecionado
    $('#user_id').on('change', function() {
        const userId = $(this).val();
        if (userId) {
            const selectedOption = $(this).find('option:selected');
            const alunoData = selectedOption.data();
            mostrarInformacoesAluno(alunoData);
        } else {
            $('#aluno-info').hide();
        }
    });

    function carregarUsuariosNaoMatriculados() {
        $.ajax({
            url: '{{ route("admin.menu.matricula.usuarios-nao-matriculados") }}',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const select = $('#user_id');
                    select.empty();
                    select.append('<option value="">Selecione um aluno...</option>');
                    
                    response.usuarios.forEach(function(usuario) {
                        const option = $('<option></option>')
                            .val(usuario.id)
                            .text(usuario.name + ' ' + usuario.sobrenome + ' (' + usuario.email + ')')
                            .data({
                                'email': usuario.email,
                                'telefone': usuario.telefone,
                                'municipio': usuario.municipio ? usuario.municipio.nome : 'N/A',
                                'provincia': usuario.municipio && usuario.municipio.provincia ? usuario.municipio.provincia.nome : 'N/A'
                            });
                        select.append(option);
                    });
                } else {
                    console.error('Erro ao carregar usuários:', response.error);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro na requisição AJAX:', error);
            }
        });
    }

    function verificarCapacidadeTurma(turmaId) {
        $.ajax({
            url: '{{ route("admin.menu.matricula.verificar-capacidade-turma") }}',
            method: 'GET',
            data: { turma_id: turmaId },
            success: function(response) {
                if (response.success) {
                    const info = $('#capacidade-info');
                    const matriculasAtivas = $('#matriculas-ativas');
                    const capacidadeTotal = $('#capacidade-total');
                    
                    matriculasAtivas.text(response.matriculas_ativas);
                    capacidadeTotal.text(response.capacidade_total);
                    
                    if (response.tem_espaco) {
                        info.removeClass('text-danger').addClass('text-success');
                        info.find('small').text('Vagas disponíveis: ' + response.espaco_disponivel);
                    } else {
                        info.removeClass('text-success').addClass('text-danger');
                        info.find('small').text('Turma lotada!');
                    }
                    
                    info.show();
                } else {
                    console.error('Erro ao verificar capacidade:', response.error);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro na requisição AJAX:', error);
            }
        });
    }

    function mostrarInformacoesAluno(alunoData) {
        const info = $('#aluno-info');
        const details = $('#aluno-details');
        
        details.html(`
            <p><strong>Email:</strong> ${alunoData.email}</p>
            <p><strong>Telefone:</strong> ${alunoData.telefone}</p>
            <p><strong>Localização:</strong> ${alunoData.municipio}, ${alunoData.provincia}</p>
        `);
        
        info.show();
    }
});
</script>
  
  