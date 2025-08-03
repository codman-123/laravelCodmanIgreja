@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp

@extends($extends)
@section('title', 'Dashboard - Usuário')

@section('content')


<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.usuario.usuario.excluir.excluir')
    @include('components.usuario.usuario.modal_usuario')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">{{ $type ?? "Usuários"}}</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.usuario.index') }}">{{ $type ?? "Usuários"}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Listagem</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">

        <!-- Botão para criar novo usuário -->
        <button class="btn btn-success " data-bs-toggle="modal" data-bs-target="#modalUsuario">
            <i class="fas fa-plus me-1"></i> Adicionar {{ $type  != null ? ($type == "Aluno Não Matriculados" ? "Aluno" : $type ) :  "Usuário"}}
        </button>

        @if (request()->fullUrl() == route('admin.menu.usuario.alunos-nao-matriculados'))
               <!-- Botão para matrícula em lote no caso de rota de aluno não matriculados -->
            <a href="{{ route('admin.menu.matricula.lote') }}" class="btn btn-primary btn">
                <i class="fas fa-users me-1"></i> Matrícular
            </a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myUserTable">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">BI</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Sobrenome</th>
                        <th scope="col">Email</th>
                        <th scope="col">Gênero</th>
                        <th scope="col">Provincia</th>
                        <th scope="col">Municipio</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Nível de Acesso</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Data de Nascimento</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id }}</td>
                            <td>{{ $usuario->bi }}</td>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->sobrenome }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->genero }}</td>
                            <td>{{ $usuario->municipio?->provincia?->nome ?? '-' }}</td>
                            <td>{{ $usuario->municipio?->nome ?? '-' }}</td>
                            <td>{{ $usuario->telefone }}</td>
                            <td>{{ $usuario->nivel_acesso->nome ?? 'N/A' }}</td>
                            <td>{{ $usuario->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $usuario->data_nascimento ? \Carbon\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') : 'N/A' }}</td>
                            <td>{{ $usuario->status}}</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $usuario->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $usuario->id }}">
                                        <li>

                                            <button type="button" data-user='@json($usuario)' class="dropdown-item" onclick="UpdateUser(this,'{{ route('admin.menu.usuario.update',[$usuario->id ])}}')" data-bs-target="#modalUsuario" data-bs-toggle="modal">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button"  class="dropdown-item" onclick="deletarUsuario('{{ $usuario->name.' '.$usuario->sobrenome}}','{{ route('admin.menu.usuario.destroy',[$usuario->id ])}}')" data-bs-target="#modalExclusaoUser" data-bs-toggle="modal">
                                                <i class="fas fa-trash me-2 text-secondary"></i> Excluir
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($usuarios->isEmpty())
                        <tr>
                            <td colspan="10" class="text-center">Nenhum usuário encontrado.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
{{-- Script do update do User via Modal  --}}
<script>
    function toggleNivelAcademico() {
        var nivelAcesso = document.getElementById('nivel_acesso_id').value;
        var block = document.getElementById('nivelAcademicoBlock');
        if (nivelAcesso == '4') {
            block.style.display = '';
            document.getElementById('nivel_academico_id').setAttribute('required', 'required');
        } else {
            block.style.display = 'none';
            document.getElementById('nivel_academico_id').removeAttribute('required');
            document.getElementById('nivel_academico_id').value = '';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('nivel_acesso_id').addEventListener('change', toggleNivelAcademico);
        toggleNivelAcademico(); // Executa ao carregar para manter o estado correto

    });


</script>

<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/datatables.min.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myUserTable').DataTable({
        });
    });
</script>


    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
        @include('components.usuario.usuario.excluir.excluir')
        @include('components.usuario.usuario.modal_usuario')
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-success fw-bold">Usuários</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.menu.usuario.index') }}">Usuários</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Listagem</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <!-- Formulário de pesquisa -->
                <form action="{{ route('admin.menu.usuario.index') }}" method="GET" class="d-flex align-items-center">
                    <input type="text" name="search" class="form-control me-2" placeholder="Pesquisar..." id="searchInput" value="{{ request('search') }}">
                    <select name="search_type" class="form-select form-select-sm me-2" id="searchType">
                        <option value="id" {{ request('search_type') == 'id' ? 'selected' : '' }}>ID</option>
                        <option value="name" {{ request('search_type') == 'name' ? 'selected' : '' }}>Nome</option>
                        <option value="email" {{ request('search_type') == 'email' ? 'selected' : '' }}>Email</option>
                    </select>
                    <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="submit" id="searchButton">
                        <i class="fas fa-search me-1"></i> Pesquisar
                    </button>
                </form>
            </div>

            <!-- Botão para criar novo usuário -->
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                <i class="fas fa-plus me-1"></i> Novo Usuário
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">BI</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Sobrenome</th>
                            <th scope="col">Email</th>
                            <th scope="col">Gênero</th>
                            <th scope="col">Provincia</th>
                            <th scope="col">Municipio</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Nível de Acesso</th>
                            <th scope="col">Sede</th>
                            <th scope="col">Data de Nascimento</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->id }}</td>
                                <td>{{ $usuario->bi }}</td>
                                <td>{{ $usuario->name }}</td>
                                <td>{{ $usuario->sobrenome }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->genero }}</td>
                                <td>{{ $usuario->municipio?->provincia?->nome ?? '-' }}</td>
                                <td>{{ $usuario->municipio?->nome ?? '-' }}</td>
                                <td>{{ $usuario->telefone }}</td>
                                <td>{{ $usuario->nivel_acesso->nome ?? 'N/A' }}</td>
                                <td>{{ $usuario->sede->nome ?? 'N/A' }}</td>
                                <td>{{ $usuario->data_nascimento ? \Carbon\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') : 'N/A' }}</td>
                                <td>{{ $usuario->status}}</td>
                                <td class="d-flex justify-content-center align-items-center">
                                    <div class="dropdown action-dropdown">
                                        <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $usuario->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $usuario->id }}">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.menu.usuario.edit', $usuario->id) }}">
                                                    <i class="fas fa-edit me-2 text-primary"></i> Editar
                                                </a>
                                            </li>
                                            <li>
                                                @include('components.usuario.usuario.excluir.botao_excluir', ['usuario' => $usuario])
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if ($usuarios->isEmpty())
                            <tr>
                                <td colspan="10" class="text-center">Nenhum usuário encontrado.</td>
                            </tr>
                        @endif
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

@if (session("usuario.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Usuário Criado Com Sucesso !',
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

@if (session("usuario.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'usuario Editado Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("usuario.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Usuário Eliminado Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@endif
