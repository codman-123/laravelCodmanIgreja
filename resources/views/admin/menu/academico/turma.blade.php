@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Turmas')

@section('content')
<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">

<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.academico.turma.excluir.excluir')
    @include('components.academico.turma.modal_turma')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Turmas</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.menu.turma.index') }}">Turmas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      
        <button class="btn btn-success btn" data-bs-toggle="modal" data-bs-target="#modalTurma">
            <i class="fas fa-plus me-1"></i> Nova Turma
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myTurmaTable">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Formador</th>
                        <th scope="col">Submódulo</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Capacidade</th>
                        <th scope="col">data Início</th>
                        <th scope="col">data fim</th>
                        <th scope="col">Horário Início</th>
                        <th scope="col">Horário Fim</th>
                        <th scope="col">Status</th>
                        @cannot('professor')
                            
                            <th scope="col" class="text-center">Ações</th>
                        @endcannot
                    </tr>
                </thead>
                <tbody>
                    @foreach ($turmas as $turma)
                        <tr>
                            <td>{{ $turma->id }}</td>
                            <td>{{ $turma->nome }}</td>
                            <td>{{ $turma->professor->name ?? 'N/A' }} {{ $turma->professor->sobrenome ?? 'N/A' }}</td>
                            <td>{{ $turma->submodulo->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->sede->nome ?? 'N/A' }}</td>
                            <td>{{ $turma->capacidade }}</td>
                            <td>{{ $turma->data_inicio }}</td>
                            <td>{{ $turma->data_fim }}</td>
                            <td>{{ $turma->horario_inicio }}</td>
                            <td>{{ $turma->horario_fim }}</td>
                            <td>{{ $turma->status }}</td>
                            @cannot('professor')
                                <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $turma->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $turma->id }}">
                                        <li>
                                            <button class="dropdown-item" data-turma='@json($turma)' onclick="updateTurma(this,'{{ route('admin.menu.turma.update',[$turma->id])}}')" data-bs-target="#modalTurma" data-bs-toggle="modal">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li> 
                                        <li>
                                            
                                        <button type="button"  onclick="deletarGrupo('{{ $turma->nome}}','{{ route('admin.menu.turma.destroy',[$turma->id])}}','turma')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalExclusao">
                                            <i class="fas fa-trash me-2 text-danger"></i> Excluir
                                        </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            @endcannot
                        </tr>
                    @endforeach
                    @if ($turmas->isEmpty())
                        <tr>
                            <td colspan="10" class="text-center">Nenhuma Turma encontrada.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/datatables.min.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myTurmaTable').DataTable({
        });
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

@if (session("turma.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Turma Criada Com Sucesso !',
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

@if (session("turma.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Turma Editada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("turma.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Turma Eliminada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
