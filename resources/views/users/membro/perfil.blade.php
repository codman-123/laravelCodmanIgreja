@extends('users.membro.layout_membro')

@section('title', 'Meu Perfil - Painel do Aluno')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Meu Perfil</h1>
            <p class="text-muted">Gerencie suas informações pessoais</p>
        </div>
        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#editarPerfilModal">
            <i class="fas fa-edit me-2"></i>Editar Perfil
        </button>
    </div>

    <!-- Resumo do Curso/Turma -->
    @if($matricula)
        <div class="card shadow-sm mb-4 animated-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                            <i class="fas fa-graduation-cap fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h4 class="mb-3">Informações Acadêmicas</h4>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <strong>Curso:</strong> {{ $curso->nome ?? 'N/A' }}
                            </div>
                            <div class="col-md-3 mb-2">
                                <strong>Turma:</strong> {{ $matricula->turma->nome ?? 'N/A' }}
                            </div>
                            <div class="col-md-3 mb-2">
                                <strong>Sede:</strong> {{ $user->sede->nome ?? 'N/A' }}
                            </div>
                            <div class="col-md-3 mb-2">
                                <strong>Nível Acadêmico:</strong> {{ $user->nivel_academico->nome ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12 text-end">
                                <small class="text-muted">Matriculado em: {{ \Carbon\Carbon::parse($matricula->created_at)->format('d/m/Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Informações Pessoais -->
        <div class="col-xl-8">
            <div class="card shadow-sm mb-4 animated-card">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i>Informações Pessoais
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Nome</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Sobrenome</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->sobrenome }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Email</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Telefone</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->telefone }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Data de Nascimento</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ \Carbon\Carbon::parse($user->data_nascimento)->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Gênero</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->genero }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Bilhete de Identidade</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->bi }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Município</label>
                            <p class="form-control-plaintext border-bottom pb-2">{{ $user->municipio->nome ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Foto de Perfil -->
        <div class="col-xl-4">
            <div class="card shadow-sm animated-card">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-camera me-2"></i>Foto de Perfil
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div class="profile-circle mx-auto mb-4" id="profileCircle" style="width: 180px; height: 180px; font-size: 64px; border: 4px solid #198754; cursor:pointer; position:relative; overflow:hidden;">
                        @if($user->foto_perfil)
                            <img src="{{ asset('storage/' . $user->foto_perfil) }}" alt="Foto de Perfil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        @else
                            {{ substr($user->name, 0, 1) }}{{ substr($user->sobrenome, 0, 1) }}
                        @endif
                        <form id="formFotoPerfil" action="{{ route('aluno.perfil.editar') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                            @csrf
                            <input type="file" id="inputFotoPerfil" name="foto_perfil" accept="image/*" onchange="document.getElementById('formFotoPerfil').submit();">
                        </form>
                    </div>
                    <h4 class="mb-2">{{ $user->name }} {{ $user->sobrenome }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Perfil -->
<div class="modal fade" id="editarPerfilModal" tabindex="-1" aria-labelledby="editarPerfilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarPerfilModalLabel">
                    <i class="fas fa-edit me-2"></i>Editar Perfil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('aluno.perfil.editar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Remover campo de foto_perfil -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sobrenome" class="form-label">Sobrenome</label>
                            <input type="text" class="form-control @error('sobrenome') is-invalid @enderror" 
                                   id="sobrenome" name="sobrenome" value="{{ old('sobrenome', $user->sobrenome) }}" required>
                            @error('sobrenome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="text" class="form-control @error('telefone') is-invalid @enderror" 
                                   id="telefone" name="telefone" value="{{ old('telefone', $user->telefone) }}" required>
                            @error('telefone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                            <input type="date" class="form-control @error('data_nascimento') is-invalid @enderror" 
                                   id="data_nascimento" name="data_nascimento" 
                                   value="{{ old('data_nascimento', $user->data_nascimento ? \Carbon\Carbon::parse($user->data_nascimento)->format('Y-m-d') : '') }}" required>
                            @error('data_nascimento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="genero" class="form-label">Gênero</label>
                            <select class="form-select @error('genero') is-invalid @enderror" id="genero" name="genero" required>
                                <option value="">Selecione...</option>
                                <option value="Masculino" {{ old('genero', $user->genero) === 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="Feminino" {{ old('genero', $user->genero) === 'Feminino' ? 'selected' : '' }}>Feminino</option>
                            </select>
                            @error('genero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="bi" class="form-label">Bilhete de Identidade</label>
                            <input type="text" class="form-control @error('bi') is-invalid @enderror" 
                                   id="bi" name="bi" value="{{ old('bi', $user->bi) }}" required>
                            @error('bi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Novo campo: Nível Acadêmico -->
                        <div class="col-md-6 mb-3">
                            <label for="nivel_academico_id" class="form-label">Nível Acadêmico</label>
                            <select class="form-select @error('nivel_academico_id') is-invalid @enderror" id="nivel_academico_id" name="nivel_academico_id" required>
                                <option value="">Selecione...</option>
                                @foreach(App\Models\NivelAcademico::all() as $nivel)
                                    <option value="{{ $nivel->id }}" {{ old('nivel_academico_id', $user->nivel_academico_id) == $nivel->id ? 'selected' : '' }}>{{ $nivel->nome }}</option>
                                @endforeach
                            </select>
                            @error('nivel_academico_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.animated-card {
    transition: box-shadow 0.3s, transform 0.3s;
}
.animated-card:hover {
    box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.15)!important;
    transform: translateY(-4px) scale(1.02);
}
.text-gray-800 {
    color: #5a5c69 !important;
}
.profile-circle {
    background: linear-gradient(135deg, #198754, #20c997);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
}
</style>
@endsection 

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var profileCircle = document.getElementById('profileCircle');
        if(profileCircle) {
            profileCircle.addEventListener('click', function() {
                document.getElementById('inputFotoPerfil').click();
            });
        }
    });

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            text: @json(session('success')),
            timer: 2500,
            showConfirmButton: false
        });
    @endif
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            text: @json(session('error')),
            timer: 3500,
            showConfirmButton: false
        });
    @endif
</script>
@endpush 