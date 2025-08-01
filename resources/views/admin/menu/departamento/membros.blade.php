@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
    if (auth()->user()->nivel_acesso_id === 4){
        $extends = 'users.aluno.layout_aluno';
    }
    if (auth()->user()->nivel_acesso_id === 5){
        $extends = 'users.membro.layout_membro';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Acadêmico - Departamento -'.$departamento->nome)

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
<!--  Modal de Criação e Edição -->  
<div class="modal fade" id="modalCriacao" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formCriacao" action="{{ route('admin.menu.departamento.adicionar_membro')}}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel2">Membro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                
                    <input type="hidden" name="departamento_id" value="{{ $departamento->id}}">    
                    <div class="form-group">
                        @error('user_id')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">membro</label>
                        <select name="user_id" id="" class="form-select" required>
                            <option disabled selected>membro</option>
                            @foreach ($users as $user )
                                <option class="usersOptions text-dark fw-bold" value="{{ $user->id}}">{{ $user->name." ".$user->sobrenome}} </option>
                            @endforeach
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
                    <h5 class="modal-title" id="deleteModalLabel">Remoção de Membro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="lead" id="p_exclusao">Tem A certeza que pretendes remover  </p>
                </div>
                <input type="hidden" name="user_id" id="user_id">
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
                <li class="breadcrumb-item"><a href="#">Departamento</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{$departamento->nome}}</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">

      
       @can('permission',$departamento)
        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalCriacao">
            <i class="fas fa-plus-circle me-1"></i> Adicionar Membro
        </button>
       @endcan


    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myDocsTable">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col">Email</th>
                        @can('permission',$departamento)
                            <th scope="col" class="text-center">Ações</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departamento->membros as $membro )
                    <tr>
                        <td>{{  $membro->name." ".$membro->sobrenome}}</td>
                        <td>{{ $membro->email}}</td>
                        @can('permission',$departamento)
                            <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                  
                                    <li>
                                        <button type="button"  onclick="deletarMembro('{{  $membro->name.' '.$membro->sobrenome}}','{{ route('admin.menu.departamento.remover_membro',[$departamento->id])}}','{{ $membro->id}}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalExclusao">
                                            <i class="fas fa-trash me-2 text-danger"></i> Excluir
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        @endcan
                        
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
@if (session("store-membro"))
<script>
   Swal.fire({
   title: "Membro Adicionado Com Sucesso !",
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

@if (session("grupo.update"))
   <script>
       Swal.fire({
       title: "Grupo Editado Com Sucesso!",
       icon: "success",
       draggable: true,
       timer: 1500
       });
   </script>
@endif
@if (session("destroy-membro"))
   <script>
       Swal.fire({
       title: "Grupo Eliminado Com Sucesso!",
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
