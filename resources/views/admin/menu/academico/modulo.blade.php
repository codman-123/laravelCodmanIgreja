@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Acadêmico - Modulo')

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.academico.modulo.excluir.excluir')
    @include('components.academico.modulo.modal_modulo')
</div>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Acadêmico</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Modulo</a></li>
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">

        @include('components.academico.modulo.botao_modulo')

    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myModuloTable">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Status</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Curso</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modulos as $modulo )
                    <tr>
                        <td>{{ $modulo->id}}</td>
                        <td>{{ $modulo->nome}}</td>
                        
                       
                        <td>{{ $modulo->descricao}}</td>
                        <td>{{ $modulo->status}}</td>
                        <td>{{ $modulo->sede->nome}}</td>

                        <td>{{ $modulo->curso->nome}}</td>

                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <button onclick="onUpdateModulo(this,'{{$modulo->nome}}','{{$modulo->descricao}}','{{$modulo->status}}','{{$modulo->sede_id}}','{{$modulo->curso_id}}')" value="{{ route('admin.menu.modulo.edit',[$modulo->id])}}" class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalCurso">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </button>
                                    </li>
                                    <li>
                                        @include('components.academico.modulo.excluir.botao_excluir',[ "url" => route('admin.menu.modulo.destroy',[$modulo->id]), "item" => $modulo->nome])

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
<script src="{{ asset('js/dataTables/datatables.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myModuloTable').DataTable({
            language: {
                url:'/js/dataTables/pt_br.json'
            }
        });

    });
</script>
@if (session("modulo.store"))
<script>
   Swal.fire({
   title: "Módulo Criado Com Sucesso !",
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

@if (session("modulo.update"))
   <script>
       Swal.fire({
       title: "Módulo Editado Com Sucesso!",
       icon: "success",
       draggable: true,
       timer: 1500
       });
   </script>
@endif
@if (session("modulo.destroy"))
   <script>
       Swal.fire({
       title: "Módulo Eliminado Com Sucesso!",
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
