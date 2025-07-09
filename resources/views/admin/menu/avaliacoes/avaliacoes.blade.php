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
