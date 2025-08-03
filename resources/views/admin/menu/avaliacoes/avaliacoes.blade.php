@extends('admin.layout')

@section('title', 'Dashboard - Avaliações')

@section('content')

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.avaliacoes.excluir.excluir')
    @include('components.avaliacoes.modal_avaliacoes')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Avaliações</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Avaliações</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avaliações</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <!-- Campo de pesquisa -->
            <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput">
            
            <!-- Seletor de tipo de pesquisa -->
            <select class="form-select form-select-sm me-2" id="searchType">
                <option value="id">ID</option>
                <option value="name">Nome</option>
            </select>

            <!-- Botão para pesquisa -->
            <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button" id="searchButton">
                <i class="fas fa-search me-1"></i> Pesquisar
            </button>
            
        </div>
        
        @include('components.avaliacoes.botao_avaliacoes')
        
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Disciplina</th>
                        <th scope="col">Tipo_Avaliações</th>
                        <th scope="col">Aluno</th>
                        <th scope="col">professor</th>
                        <th scope="col">Nota</th>
                        <th scope="col">Data</th>
                        <th scope="col">Observervações</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dados fixos -->
                    <tr>
                        <td>1</td>
                        <td>Trei</td>
                        <td>Nao sei</td>
                        <td>Begave</td>
                        <td>Fictor</td>
                        <td>1</td>
                        <td>Extro</td>
                        <td>nao sei</td>
                        
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </a>
                                    </li>
                                    <li>
                                        @include('components.avaliacoes.excluir.botao_excluir')
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Trei</td>
                        <td>Nao sei</td>
                        <td>Begave</td>
                        <td>Fictor</td>
                        <td>1</td>
                        <td>Extro</td>
                        <td>nao sei</td>

                        
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </a>
                                    </li>
                                    <li>
                                        @include('components.avaliacoes.excluir.botao_excluir')
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <!-- Adicione mais dados fixos conforme necessário -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="form-avaliacao" method="POST" action="{{ route('admin.menu.avaliacoes.store') }}">
    @csrf
    <div class="row mb-3">
        <div class="col-md-3 mb-3">
            <label for="data_avaliacao" class="form-label">Data da Avaliação</label>
            <input type="date" class="form-control" id="data_avaliacao" name="data_avaliacao" value="{{ date('Y-m-d') }}" readonly required>
        </div>
        <!-- Esconder sede, município e província para secretário -->
        @if($user->nivel_acesso_id != 2)
            <div class="col-md-3 mb-3">
                <label for="sede_id" class="form-label">Sede</label>
                <select class="form-select" id="sede_id" name="sede_id">
                    @foreach($sedes as $sede)
                        <option value="{{ $sede->id }}" {{ $user->sede_id == $sede->id ? 'selected' : '' }}>{{ $sede->nome }}</option>
                    @endforeach
                </select>
            </div>
            <!-- município e província -->
        @endif
        <!-- ... outros campos ... -->
    </div>
    <!-- Listagem de alunos igual à frequência -->
    <div class="row mb-3">
        <div class="col-12">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nome do Aluno</th>
                        <th>Nota</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody id="alunos-avaliacao-tbody">
                    @foreach($alunos as $aluno)
                        <tr>
<<<<<<< HEAD
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                        @if($avaliacao->aluno && $avaliacao->aluno->foto_perfil)
                                            <img src="{{ asset('storage/' . $avaliacao->aluno->foto_perfil) }}" alt="Foto de Perfil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                        @else
                                            {{ substr($avaliacao->aluno->name ?? 'A', 0, 1) }}{{ substr($avaliacao->aluno->sobrenome ?? '', 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $avaliacao->aluno->name ?? 'N/A' }} {{ $avaliacao->aluno->sobrenome ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
=======
                            <td>{{ $aluno->name }} {{ $aluno->sobrenome }}</td>
>>>>>>> morgado_prod_v1
                            <td><input type="number" name="notas[{{ $aluno->id }}]" min="0" max="20" step="0.1" class="form-control" required></td>
                            <td><button type="submit" class="btn btn-primary btn-sm">Avaliar</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</form>
<script>
document.getElementById('form-avaliacao').addEventListener('submit', function(e) {
    // Validação: só pode avaliar na data de hoje
    var dataAvaliacao = document.getElementById('data_avaliacao').value;
    var hoje = new Date().toISOString().slice(0, 10);
    if (dataAvaliacao !== hoje) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Data inválida',
            text: 'Só é permitido avaliar na data de hoje!'
        });
        return false;
    }
});
</script>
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
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: all 0.3s ease;
    }
    
    .action-dropdown .btn-icon:hover {
        background-color: #e9ecef;
    }
    
    .action-dropdown .dropdown-item {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
</style>
@endpush

@if (session("avaliacao.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Avaliação Criada Com Sucesso !',
      timer: 1500,
      showConfirmButton: false
   });
</script>
@endif

@if ($errors->any())
   <script>
       Swal.fire({
           icon: 'error',
           title: 'Erro',
           text: 'Verifique os Dados e Tente Novamente'
       });
   </script>
@endif

@if (session("avaliacao.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Avaliação Editada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("avaliacao.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Avaliação Eliminada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
