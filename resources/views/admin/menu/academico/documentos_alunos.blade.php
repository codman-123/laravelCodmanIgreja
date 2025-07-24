@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Acadêmico - Documentos - alunos')

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
<!--  Modal de Criação e Edição -->  
<div class="modal fade" id="modalCriacao" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formCriacao" action="{{ route('admin.menu.alunos.documentos.store')}}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel2">Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        @error('nome')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Nome do Documento</label>
                        <select name="nome" id="" class="form-select">
                            <option disabled selected>Nome</option>
                           
                            <option class="documentosOptions" value="Certifado do Ensino Primário">Certifado do Ensino Primário</option>
                            <option class="documentosOptions" value="Certifado do Ensino Médio">Certifado do Ensino Médio</option>
                            <option class="documentosOptions" value="Certifado do Ensino Superior">Certifado do Ensino Superior</option>
                            <option class="documentosOptions" value="Mestrado">Mestrado</option>
                          
                        </select>
                    </div>
                    
                    <div class="form-group mb-2">
                        @error('path')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Documento</label>
                        <input type="file" name="path" id="path" class="form-control">
                    </div>

                    <div class="form-group">
                        @error('aluno_id')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Aluno</label>
                        <select name="aluno_id" id="" class="form-select">
                            <option disabled selected>Aluno</option>
                            @foreach ($alunos as $aluno )
                                <option class="alunosOptions text-dark fw-bold" value="{{ $aluno->id}}">{{ $aluno->name." ".$aluno->sobrenome}} </option>
                            @endforeach
                        </select>
                    </div>
                    @cannot('presidente')
                        <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id}}" id="">
                    @endcannot
                    @can('presidente')
                        <div class="form-group">
                        @error('sede_id')
                            <p class="lead text-danger">{{$message}}</p>
                        @enderror
                        <label for="#" class="form-label">Aluno</label>
                        <select name="sede_id" id="" class="form-select">
                            <option disabled selected>Sede</option>
                            @foreach ($sedes as $sede )
                                <option class="sedesOptions text-dark fw-bold" value="{{ $sede->id}}">{{ $sede->nome}} </option>
                            @endforeach
                        </select>
                    </div>
                    @endcan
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
                    <h5 class="modal-title" id="deleteModalLabel">Exclusão de Documento</h5>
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
                <li class="breadcrumb-item"><a href="#">Documentos - Alunos</a></li>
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
                        <th scope="col">Aluno</th>
                        <th scope="col">Documento</th>
                        @can('presidente')
                            <th scope="col">Sede</th>
                        @endcan
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($documentos as $documento )
                    <tr>
                        <td>{{ $documento->id}}</td>
                        <td>{{ $documento->nome}}</td>
                        
                        <td>{{ $documento->aluno->name." ".$documento->aluno->sobrenome}}</td>
                        <td><a href="{{ asset('storage/'.$documento->path)}}">Abrir</a></td>
                        @can('presidente')
                            <td>{{$documento->sede->nome}}</td>
                        @endcan

                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <button type="button" onclick="editarDocumento('{{$documento->nome}}','{{ $documento->aluno->id}}','{{ $documento->sede_id}}','{{ route('admin.menu.alunos.documentos.update',[$documento->id])}}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalCriacao">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button"  onclick="deletarDocumento('{{ $documento->nome }}','{{$documento->aluno->name}}','{{ route('admin.menu.alunos.documentos.destroy',[$documento->id])}}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalExclusao">
                                            <i class="fas fa-trash me-2 text-primary"></i> Excluir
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
@if (session("doc.store"))
<script>
   Swal.fire({
   title: "Documento Criado Com Sucesso !",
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

@if (session("doc.update"))
   <script>
       Swal.fire({
       title: "Documento Editado Com Sucesso!",
       icon: "success",
       draggable: true,
       timer: 1500
       });
   </script>
@endif
@if (session("dov.destroy"))
   <script>
       Swal.fire({
       title: "Documento Eliminado Com Sucesso!",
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
