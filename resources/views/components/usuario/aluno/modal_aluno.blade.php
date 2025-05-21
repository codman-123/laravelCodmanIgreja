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
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nomeCurso" class="form-label">Nome Completo</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">Data_Nascimento</label>
            <input type="date" class="form-control" id="nomeCurso" name="nome" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">Endereço</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descricaoCurso" class="form-label">BI</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

          </div>

          <div class="row">

            <div class="col-md-5 mb-1">
              <label for="descricaoCurso" class="form-label">Email</label>
              <input type="text" class="form-control" id="nomeCurso" name="nome" required>
            </div>

            <div class="col-md-3 mb-1">
              <label for="horarioCurso" class="form-label">Telefone</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-3 mb-3">
              <label for="horarioCurso" class="form-label">Tipo</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Senha</label>
              <input type="email" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Sede</label>
              <input type="text" class="form-control" id="horarioCurso" name="horario" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="horarioCurso" class="form-label">Nível_Acesso</label>
              <input type="email" class="form-control" id="horarioCurso" name="horario" required>
            </div>

            <div class="col-md-6 mb-3">
              <label for="statusCurso" class="form-label">Status</label>
              <select class="form-select" id="statusCurso" name="status" required>
                <option value="1" selected>Ativo</option>
                <option value="0">Inativo</option>
              </select>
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
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="name" class="form-label">Nome Completo</label>

            @error('name')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="name" name="name" required
                value="{{ old('name', isset($student) ? $student->nome : '') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="birth_date" class="form-label">Data de Nascimento</label>
            @error('birth_date')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="date" class="form-control" id="birth_date" name="birth_date" required
                value="{{ old('birth_date', isset($student) ? $student->data_nascimento : '') }}">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="address" class="form-label">Endereço</label>
            @error('address')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="address" name="address" required
                value="{{ old('address', isset($student) ? $student->endereco : '') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="bi" class="form-label">BI</label>
            @error('bi')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="bi" name="bi" required
                value="{{ old('bi', isset($student) ? $student->bi : '') }}">
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-1">
            <label for="email" class="form-label">Email</label>
            @error('email')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="email" name="email" required
                value="{{ old('email', isset($student) ? $student->email : '') }}">
        </div>

        <div class="col-md-6 mb-1">
            <label for="phone_number" class="form-label">Telefone</label>
            @error('phone_number')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="text" class="form-control" id="phone_number" name="phone_number" required
                value="{{ old('phone_number', isset($student) ? $student->telefone : '') }}">
        </div>

        {{-- <div class="col-md-3 mb-3">
            <label for="horarioCurso" class="form-label">Tipo</label>
            <input type="text" class="form-control" id="horarioCurso" name="horario" required>
        </div> --}}
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label for="status" class="form-label">Status</label>
            @error('status')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <select class="form-select" id="status" name="status" required>
                <option value="Ativo" selected {{ old('status', default: isset($student) ? ($student->status == "Ativo" ? "selected" : '') : '') }}>Ativo</option>
                <option value="Inativo" {{ old('status', default: isset($student) ? ($student->status == "Inativo" ? "selected" : '') : '') }}>Inativo</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="sede" class="form-label">Sede</label>
            @error('sede')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <select name="sede" id="sede" class="form-control" required>
                <option selected disabled>Selecionar uma Sede</option>
                @foreach ($sedes as $sede)
                    <option value="{{ $sede->id }}" {{isset($student) ? ($student->sede_id == $sede->id ? 'selected' : '') : ''}}>
                        {{ $sede->nome }} | {{ $sede->id }}
                    </option>
                @endforeach
            </select>

        </div>
    </div>

    <div class="row">
        {{-- <div class="col-md-6 mb-3">
            <label for="horarioCurso" class="form-label">Nível_Acesso</label>
            <input type="email" class="form-control" id="horarioCurso" name="horario" required>
        </div> --}}

        <div class="col-md-12 mb-3">
            <label for="password" class="form-label">Senha [Default: password]</label>
            @error('password')
                <span class="text-danger"><strong>{{ $message }}</strong></span>
            @enderror
            <input type="password" class="form-control" id="password" name="password" required value="password">
        </div>

    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-success">Salvar</button>
</div>
