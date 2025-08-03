@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp

@extends($extends)
@section('title', 'Dashboard - Actividades')
@section('content')
<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.actividades.excluir.excluir')
    @include('components.actividades.modal_actividades')

<!--  Modal de Visualização -->
<div class="modal fade" id="modaldeVisualizacao" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel2">Descrição</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modal_descricao"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Actividades</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Actividades</a></li>
                <li class="breadcrumb-item active" aria-current="page">Actividades</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        @cannot('professor')
            
            @include('components.actividades.botao_actividades')
        @endcannot

    </div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table class="table table-hover" id="myActividadeTable">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Data Inicio</th>
                        <th scope="col">Data Término</th>
                        
                        <th scope="col">Horário de Inicio</th>
                        <th scope="col">Horário de Término</th>
                        <th scope="col">Local</th>
                        <th scope="col">Sede</th>
                        <th scope="col">Status</th>
                        @cannot('professor')
                            
                            <th scope="col" class="text-center">Ações</th>
                        @endcannot
                    </tr>
                </thead>
                <tbody>
                    @foreach ($actividades as $actividade )

                    <tr>
                        <td>{{ $actividade->id}}</td>
                        <td>{{ $actividade->nome}}</td>
                        <td>
                            <button class="btn btn-primary" type="button" data-bs-toggle="modal" onclick="visualizarDescricao('modal_descricao','{{ $actividade->descricao}}')"  data-bs-target="#modaldeVisualizacao"> Ver Descrição </button>
                        </td>
                        <td>{{ $actividade->data_inicio}}</td>
                        <td>{{ $actividade->data_fim}}</td>
                        <td>{{ $actividade->horario_inicio}}</td>
                        <td>{{ $actividade->horario_fim}}</td>
                        <td>{{ $actividade->local}}</td>
                        <td>{{ $actividade->sede->nome}}</td>
                        <td>{{ $actividade->status  ? "Ativo" : "Inativo"}}</td>
                        @cannot('professor')
                            <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    <li>
                                        <button onclick="onUpdateActividade(this)" value="{{ route('admin.menu.actividade.edit',[$actividade->id])}}" class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalActividade">
                                            <i class="fas fa-edit me-2 text-primary"></i> Editar
                                        </button>
                                    </li>
                                    <li>
                                        @include('components.actividades.excluir.botao_excluir',[ "url" => route('admin.menu.actividade.destroy',[$actividade->id]), "item" => $actividade->nome ])
                                    </li>
                                </ul>
                            </div>
                        </td>
                        @endcannot
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('js/cruds_sac.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script src="{{ asset('js/dataTables/datatables.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myActividadeTable').DataTable({
            language: {
                url:'/js/dataTables/pt_br.json'
            }
        });

    });
</script>
@if (session("actividade.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Actividade Criada Com Sucesso !',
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

@if (session("actividade.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Actividade Editada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("actividade.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Actividade Eliminada Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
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
