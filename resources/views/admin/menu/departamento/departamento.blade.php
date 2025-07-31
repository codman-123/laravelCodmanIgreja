@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Acadêmico - Departamentos')

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
<!--  Modal de Criação e Edição -->  
<div class="modal fade" id="modalCriacao" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formCriacao" action="{{ route('admin.menu.departamento.store')}}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel2">Departamento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        @error('nome')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Nome (grupo)</label>
                        <input type="text" name="nome" id="nome" class="form-control">
                    </div>
                    @cannot('presidente')
                        <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id}}" id="">
                    @endcannot
                    @can('presidente')
                        
                    <div class="form-group">
                        @error('sede_id')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Sedes</label>
                        <select name="sede_id" id="" class="form-select">
                            <option disabled selected>Sede</option>
                            @foreach ($sedes as $sede )
                                <option class="sedesOptions text-dark fw-bold" value="{{ $sede->id}}">{{ $sede->nome}} </option>
                            @endforeach
                        </select>
                    </div>
                    @endcan
                    <div class="form-group">
                        @error('user_id')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Responsáveis</label>
                        <select name="user_id" id="" class="form-select">
                            <option disabled selected>responsável</option>
                            @foreach ($users as $user )
                                <option class="usersOptions text-dark fw-bold" value="{{ $user->id}}">{{ $user->name." ".$user->sobrenome}} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        @error('status')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Status</label>
                        <select name="status" id="" class="form-select">
                            <option disabled selected>Status</option>
                            <option class="statusOptions text-dark fw-bold"  value="ativo">Ativo </option>
                            <option class="statusOptions text-dark fw-bold" value="inativo">Inativo </option>
                            
                        </select>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Enviar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </form>
    </div>
</div>


<!--  Modal de Exclusão -->  
<div class="modal fade" id="modalExclusao" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="post" id="formExclusao">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Exclusão de Departamento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="lead" id="p_exclusao">Tem A certeza que pretendes deletar  </p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Confirmar</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </form>
    </div>
</div>


</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Acadêmico</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Departamentos</a></li>
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">

        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalCriacao">
            <i class="fas fa-plus-circle me-1"></i> Novo Registo
        </button>

    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myDocsTable">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Responsável</th>
                        @can('presidente')
                            <th scope="col">Sede</th>
                        @endcan
                        <th scope="col">membros</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departamentos as $departamento )
                    <tr>
                        <td>{{ $departamento->id}}</td>
                        <td>{{ $departamento->nome}}</td>
                        
                        <td>{{  $departamento->lider->name." ".$departamento->lider->sobrenome}}</td>
                        @can('presidente')
                            <td>{{ $departamento->sede->nome}}</td>
                        @endcan
                        <td ><a href="{{ route('admin.menu.departamento.show',[$departamento->id])}}"> <i class="fas fa-eye text-primary"></i> </a></td>
                     
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <button type="button" onclick="editarGrupo('{{ $departamento->nome}}','{{ $departamento->status}}','{{ $departamento->user_id}}','{{ $departamento->sede_id}}','{{ route('admin.menu.departamento.update',[$departamento->id]) }}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalCriacao">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button"  onclick="deletarGrupo('{{ $departamento->nome}}','{{ route('admin.menu.departamento.destroy',[$departamento->id])}}','departamento')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalExclusao">
                                            <i class="fas fa-trash me-2 text-danger"></i> Excluir
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/datatables.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myDocsTable').DataTable({
        });
    });
</script>
@if (session("departamento.store"))
<script>
   Swal.fire({
   title: "departamento Criado Com Sucesso !",
   icon: "success",
   draggable: true,
   timer: 1500
   });
</script>
@endif

@if ($errors->any())
   <script>
       Swal.fire({
           icon: 'error',
           title: 'Erro de Validação',
           text: 'Verifique os Dados e Tente Novamente'
       });
   </script>
@endif

@if (session("departamento.update"))
   <script>
       Swal.fire({
       title: "departamento Editado Com Sucesso!",
       icon: "success",
       draggable: true,
       timer: 1500
       });
   </script>
@endif
@if (session("departamento.destroy"))
   <script>
       Swal.fire({
       title: "departamento Eliminado Com Sucesso!",
       icon: "success",
       timer: 1500,
       draggable: true
       });
   </script>
@endif
@endsection

@push('styles')
<style>
    .erro{
        color: red;
        font-size: .8rem;
        font-weight: 600;
    }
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
