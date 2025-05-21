<div class="modal-body">
    <!-- Conteúdo do formulário -->
    <div class="mb-3">
        <label for="student" class="form-label">Aluno</label>
        {{-- <input type="text" class="form-control" id="" name="nome" required value="{{ old('nome') }}"> --}}
        @error('student')
            <span class="text-danger"><strong>{{ $message }}</strong></span>
        @enderror
        <select name="student" id="student" class="form-control" required>
            <option selected disabled>Selecionar um Aluno</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}" {{isset($registration) ? ($registration->aluno_id == $student->id ? 'selected' : '') : ''}}>
                    {{ $student->nome }} | {{ $student->id }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="class" class="form-label">Turma</label>
        @error('class')
            <span class="text-danger"><strong>{{ $message }}</strong></span>
        @enderror
        <select name="class" id="class" class="form-control" required>
            <option selected disabled>Selecionar uma Turma</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" {{isset($registration) ? ($registration->turma_id == $class->id ? 'selected' : '') : ''}}>
                    A{{ $class->id }}
                </option>
            @endforeach
        </select>
    </div>
    {{-- <div class="mb-3">
        <label for="descricaoCurso" class="form-label">Data</label>
        <input type="date" class="form-control" id="descricaoCurso" name="descricao" />

    </div> --}}
    <div class="row">
        {{-- <div class="col-md-6 mb-3">
            <label for="horarioCurso" class="form-label">Pagamento</label>
            <input type="text" class="form-control" id="horarioCurso" name="horario" required>
        </div> --}}
        <div class="col-md-12 mb-3">
            <label for="cost_pay" class="form-label">Custo a pagar </label>
            @error('cost_pay')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="cost_pay" name="cost_pay" required
                value="{{ old('cost_pay', isset($registration) ? $registration->valor : '') }}">
        </div>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        @error('status')
            <span class="text-danger"><strong>{{ $message }}</strong></span>
        @enderror
        <select class="form-select" id="status" name="status" required>
            <option value="Aprovado" selected {{ old('status', default: isset($student) ? ($student->status == "Aprovado" ? "selected" : '') : '') }}>Aprovado</option>
            <option value="Em análise" {{ old('status', default: isset($student) ? ($student->status == "Em análise" ? "selected" : '') : '') }}>Em análise</option>
        </select>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-success">Salvar</button>
</div>
