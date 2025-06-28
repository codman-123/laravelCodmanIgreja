<div class="modal fade" id="modalTurma" tabindex="-1" aria-labelledby="modalTurmaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTurmaLabel">Nova Turma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTurma" action="{{ route('admin.menu.turma.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome"
                                value="{{ old('nome') }}" required maxlength="25">
                            @error('nome')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="user_id" class="form-label">Professor</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="" disabled {{ old('user_id') ? '' : 'selected' }}>Selecione um
                                    professor</option>
                                @foreach ($professores as $professor)
                                    <option value="{{ $professor->id }}"
                                        {{ old('user_id') == $professor->id ? 'selected' : '' }}>{{ $professor->name }}
                                        {{ $professor->sobrenome }}</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="submodulo_id" class="form-label">Submódulo</label>
                            <select class="form-select" id="submodulo_id" name="submodulo_id" required>
                                <option value="" disabled {{ old('submodulo_id') ? '' : 'selected' }}>Selecione um
                                    submódulo</option>
                                @foreach ($submodulos as $submodulo)
                                    <option value="{{ $submodulo->id }}"
                                        {{ old('submodulo_id') == $submodulo->id ? 'selected' : '' }}>
                                        {{ $submodulo->nome }}</option>
                                @endforeach
                            </select>
                            @error('submodulo_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            @if (auth()->user()->nivel_acesso_id != 2)
                                <label for="sede_id" class="form-label">Sede</label>
                                <select class="form-select" id="sede_id" name="sede_id" required>
                                    <option value="" {{ old('sede_id') ? '' : 'selected' }}>Selecione...</option>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}"
                                            {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                                            {{ $sede->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sede_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            @else
                                <label class="form-label">Sede</label>
                                <input type="text" class="form-control"
                                    value="{{ auth()->user()->sede->nome ?? 'N/A' }}" readonly>
                                <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id }}">
                            @endif
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacidade" class="form-label">Capacidade</label>
                            <input type="number" class="form-control" id="capacidade" name="capacidade"
                                value="{{ old('capacidade') }}" required min="1">
                            @error('capacidade')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="ativo" {{ old('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="inativo" {{ old('status') == 'inativo' ? 'selected' : '' }}>Inativo
                                </option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="data_inicio" class="form-label">Data Início</label>
                            <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                                value="{{ old('data_inicio') }}" required>
                            <div id="data_inicio_error" class="text-danger"></div>
                            @error('data_inicio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="data_fim" class="form-label">Data Fim</label>
                            <input type="date" class="form-control" id="data_fim" name="data_fim"
                                value="{{ old('data_fim') }}" required>
                            <div id="data_fim_error" class="text-danger"></div>
                            @error('data_fim')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="horario_inicio" class="form-label">Horário Início</label>
                            <input type="time" class="form-control" id="horario_inicio" name="horario_inicio"
                                value="{{ old('horario_inicio') }}" required min="07:00" max="18:00">
                            <div id="horario_inicio_error" class="text-danger"></div>
                            @error('horario_inicio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="horario_fim" class="form-label">Horário Fim</label>
                            <input type="time" class="form-control" id="horario_fim" name="horario_fim"
                                value="{{ old('horario_fim') }}" required min="08:00" max="18:00">
                            <div id="horario_fim_error" class="text-danger"></div>
                            @error('horario_fim')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Criar Turma</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formTurma');
        const dataInicioInput = document.getElementById('data_inicio');
        const dataFimInput = document.getElementById('data_fim');
        const horarioInicioInput = document.getElementById('horario_inicio');
        const horarioFimInput = document.getElementById('horario_fim');
        const dataInicioError = document.getElementById('data_inicio_error');
        const dataFimError = document.getElementById('data_fim_error');
        const horarioInicioError = document.getElementById('horario_inicio_error');
        const horarioFimError = document.getElementById('horario_fim_error');

        // Definir a data mínima para data_inicio como a data atual
        const today = new Date().toISOString().split('T')[0];
        dataInicioInput.setAttribute('min', today);

        // Atualizar a data mínima de data_fim com base em data_inicio
        function updateDataFimMin() {
            const dataInicio = dataInicioInput.value;
            if (dataInicio) {
                const nextDay = new Date(dataInicio);
                nextDay.setDate(nextDay.getDate() + 1);
                const minDataFim = nextDay.toISOString().split('T')[0];
                dataFimInput.setAttribute('min', minDataFim);
            } else {
                // Se data_inicio não estiver definida, usar amanhã como mínimo
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                dataFimInput.setAttribute('min', tomorrow.toISOString().split('T')[0]);
            }
        }

        // Função para validar data de início
        function validateDataInicio() {
            const dataInicio = dataInicioInput.value;
            if (dataInicio < today) {
                dataInicioError.textContent = 'A data de início deve ser a data atual ou posterior.';
                return false;
            }
            dataInicioError.textContent = '';
            updateDataFimMin(); // Atualizar o mínimo de data_fim
            return true;
        }

        // Função para validar data de fim
        function validateDataFim() {
            const dataInicio = dataInicioInput.value;
            const dataFim = dataFimInput.value;
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const tomorrowStr = tomorrow.toISOString().split('T')[0];

            if (dataFim < tomorrowStr) {
                dataFimError.textContent = 'A data de fim deve ser posterior à data atual.';
                return false;
            }
            if (dataInicio && dataFim <= dataInicio) {
                dataFimError.textContent = 'A data de fim deve ser posterior à data de início.';
                return false;
            }
            dataFimError.textContent = '';
            return true;
        }

        // Função para validar horário de início
        function validateHorarioInicio() {
            const horarioInicio = horarioInicioInput.value;
            const [hour, minute] = horarioInicio.split(':').map(Number);
            if (hour < 7 || hour > 18 || (hour === 18 && minute > 0)) {
                horarioInicioError.textContent = 'O horário de início deve estar entre 07:00 e 18:00.';
                return false;
            }
            horarioInicioError.textContent = '';
            return true;
        }

        // Função para validar horário de fim
        function validateHorarioFim() {
            const horarioInicio = horarioInicioInput.value;
            const horarioFim = horarioFimInput.value;
            const [startHour, startMinute] = horarioInicio.split(':').map(Number);
            const [endHour, endMinute] = horarioFim.split(':').map(Number);
            if (horarioFim <= horarioInicio) {
                horarioFimError.textContent = 'O horário de fim deve ser posterior ao horário de início.';
                return false;
            }
            if (endHour > 18 || (endHour === 18 && endMinute > 0)) {
                horarioFimError.textContent = 'O horário de fim não pode ser após 18:00.';
                return false;
            }
            horarioFimError.textContent = '';
            return true;
        }

        // Validar ao alterar os campos
        dataInicioInput.addEventListener('change', () => {
            validateDataInicio();
            validateDataFim(); // Revalidar data de fim
        });
        dataFimInput.addEventListener('change', validateDataFim);
        horarioInicioInput.addEventListener('change', () => {
            validateHorarioInicio();
            validateHorarioFim(); // Revalidar horário de fim
        });
        horarioFimInput.addEventListener('change', validateHorarioFim);

        // Validar antes de submeter o formulário
        form.addEventListener('submit', (e) => {
            const isDataInicioValid = validateDataInicio();
            const isDataFimValid = validateDataFim();
            const isHorarioInicioValid = validateHorarioInicio();
            const isHorarioFimValid = validateHorarioFim();

            if (!isDataInicioValid || !isDataFimValid || !isHorarioInicioValid || !isHorarioFimValid) {
                e.preventDefault();
                alert('Por favor, corrija os erros no formulário antes de enviar.');
            }
        });

        // Inicializar a validação de data_fim
        updateDataFimMin();
    });
</script>
