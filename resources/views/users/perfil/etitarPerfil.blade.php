@extends('users.perfil')
@section('title', 'Editar Perfil')

@section('perfil')
<div class="container"> 
    <div class="row justify-content-center">
        
        <div class="col-lg-8">
            <div class="form-container p-4 bg-white rounded shadow-sm">
                <h2 class="text-success text-center">Atualizar Usuário</h2>
                <p class="text-muted text-center">Preencha todos os campos obrigatórios</p>
                <form>
                    <div class="mb-3">
                        <label for="nome_completo" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome_completo" name="nome_completo" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="bi" class="form-label">Número do BI <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="bi" name="bi" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nascimento" class="form-label">Data de Nascimento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="nascimento" name="nascimento" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="endereco" class="form-label">Endereço <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="endereco" name="endereco" required>
                        </div>
                        <div class="col-md-4">
                            <label for="telefone" class="form-label">Telefone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="telefone" name="telefone" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Senha <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-outline-secondary me-2">Cancelar</button>
                        <button type="submit" class="btn btn-success">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('confperfiljs')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
</script>
@endpush
@endsection
