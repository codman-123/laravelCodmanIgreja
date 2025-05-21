{{-- <div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <form id="formCurso" method="" action="">
          <div class="modal-body">
            <!-- Conteúdo do formulário -->
            <div class="mb-3">
              <label for="nomeCurso" class="form-label">Descrição</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>
            <div class="mb-3">
              <label for="descricaoCurso" class="form-label">Curso</label>
              <input type="text" class="form-control" id="descricaoCurso" name="descricao"/>
            </div>
            <div class="mb-3">
              <label for="fotoCurso" class="form-label">Foto</label>
              <input type="file" class="form-control" id="fotoCurso" name="foto" accept="image/*">
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="horarioCurso" class="form-label">Tipo</label>
                <input type="text" class="form-control" id="horarioCurso" name="horario" required>
              </div>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-success">Salvar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

   --}}


<div class="modal-body">
    <!-- Conteúdo do formulário -->
    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea name="description" class="form-control" id="" cols="5" rows="5"
            required>{{ old('description', isset($doc) ? $doc->descricao : '') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="course" class="form-label">Curso</label>
        @error('course')
            <span class="text-danger"><strong>{{ $message }}</strong></span>
        @enderror
        <select name="course" id="course" class="form-control" required>
            <option selected disabled>Selecionar um Curso</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" {{isset($doc) ? ($doc->curso_id == $course->id ? 'selected' : '') : ''}}>
                    {{ $course->nome }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="course" class="form-label">Disciplina</label>
        @error('subject')
            <span class="text-danger"><strong>{{ $message }}</strong></span>
        @enderror
        <select name="subject" id="subject" class="form-control" required>
            <option selected disabled>Selecionar uma Disciplina</option>
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}" {{isset($doc) ? ($doc->disciplina_id == $subject->id ? 'selected' : '') : ''}}>
                    {{ $subject->nome }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="doc" class="form-label">Documento</label>
        <input type="file" class="form-control" id="doc" name="doc" {{-- accept="image/*" --}}>
    </div>
    <div class="row">
        <div class="col-md-12 mb-3">
            <label for="document_type" class="form-label">Tipo do Documento</label>
            {{-- <input type="text" class="form-control" id="horarioCurso" name="horario" required> --}}
            @error('document_type')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <select class="form-select" id="document_type" name="document_type" required>
                <option selected disabled>Selecionar um Tipo</option>
                <option value="Boletim de Notas" {{ old('document_type', isset($doc) ? ($doc->tipo == "Boletim de Notas" ? "selected" : '') : '') }}>Boletim de Notas</option>
                <option value="Plano de Aula" {{ old('document_type', isset($doc) ? ($doc->tipo == "Plano de Aula" ? "selected" : '') : '') }}>Plano de Aula</option>
                <option value="Frequência do Aluno" {{ old('document_type', isset($doc) ? ($doc->tipo == "Frequência do Aluno" ? "selected" : '') : '') }}>Frequência do Aluno</option>
                <option value="Relatório de Atividades" {{ old('document_type', isset($doc) ? ($doc->tipo == "Relatório de Atividades" ? "selected" : '') : '') }}>Relatório de Atividades</option>
                <option value="Declaração de Matrícula" {{ old('document_type', isset($doc) ? ($doc->tipo == "Declaração de Matrícula" ? "selected" : '') : '') }}>Declaração de Matrícula</option>
                <option value="Certificado de Conclusão" {{ old('document_type', isset($doc) ? ($doc->tipo == "Certificado de Conclusão" ? "selected" : '') : '') }}>Certificado de Conclusão
                </option>
                <option value="Ficha de Inscrição" {{ old('document_type', isset($doc) ? ($doc->tipo == "Ficha de Inscrição" ? "selected" : '') : '') }}>Ficha de Inscrição</option>
                <option value="Termo de Responsabilidade" {{ old('document_type', isset($doc) ? ($doc->tipo == "Termo de Responsabilidade" ? "selected" : '') : '') }}>Termo de Responsabilidade</option>
                <option value="Documento de Identidade" {{ old('document_type', isset($doc) ? ($doc->tipo == "Documento de Identidade" ? "selected" : '') : '') }}>Documento de Identidade</option>
                <option value="Autorização dos Pais" {{ old('document_type', isset($doc) ? ($doc->tipo == "Autorização dos Pais" ? "selected" : '') : '') }}>Autorização dos Pais</option>
                <option value="Relatório Disciplinar" {{ old('document_type', isset($doc) ? ($doc->tipo == "Relatório Disciplinar" ? "selected" : '') : '') }}>Relatório Disciplinar</option>
                <option value="Comprovativo de Pagamento" {{ old('document_type', isset($doc) ? ($doc->tipo == "Comprovativo de Pagamento" ? "selected" : '') : '') }}>Comprovativo de Pagamento
                </option>
                <option value="Contrato de Matrícula" {{ old('document_type', isset($doc) ? ($doc->tipo == "Contrato de Matrícula" ? "selected" : '') : '') }}>Contrato de Matrícula</option>
                <option value="Regimento Interno" {{ old('document_type', isset($doc) ? ($doc->tipo == "Regimento Interno" ? "selected" : '') : '') }}>Regimento Interno</option>
                <option value="Atas de Reunião" {{ old('document_type', isset($doc) ? ($doc->tipo == "Atas de Reunião" ? "selected" : '') : '') }}>Atas de Reunião</option>
                <option value="Outro" {{ old('document_type', isset($doc) ? ($doc->tipo == "Outro" ? "selected" : '') : '') }}>Outro</option>
            </select>
        </div>
    </div>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-success">Salvar</button>
</div>
