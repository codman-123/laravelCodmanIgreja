@extends('admin.layout')

@section('title', 'Dashboard - Avaliações')

@section('content')



<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    <!-- Modal de Exlução-->
    @include('components.sede.excluir.excluir')
    <!-- Modal de adição e Edição  -->
    @include('components.sede.modal_sede')
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Sede</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Sede</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sede</li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">

        @include('components.sede.botao_sede')

    </div>
    <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover" id="mySedeTable">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Data_Fundação</th>
                            <th scope="col">Capacidade de Alunos</th>
                            <th scope="col">Província</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sedes as $sede )
       
                        <tr>
                            <td>{{$sede->id}}</td>
                            <td>{{$sede->nome}}</td>
                            <td>{{$sede->telefone}}</td>
                            <td>{{$sede->email}}</td>
                            <td>{{$sede->data_fundacao}}</td>
                            <td>{{$sede->capacidade_de_alunos}}</td>
                            <td>{{$sede->provincia->nome}}</td>

                            <td>
                                <span class="badge bg-success">{{$sede->tipo}}</span>
                            </td>
                            <td>
                                {{$sede->status ? "Activa" : "Inactiva"}}
                            </td>
                            <td class="d-flex justify-content-center align-items-center">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                        <li>
                                            <button onclick="onUpdate(this)" value="{{ route('admin.menu.sede.edit',[$sede->id])}}" class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalSede">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li>
                                        <li>
                                            @include('components.sede.excluir.botao_excluir',['url' => route('admin.menu.sede.destroy',[$sede->id]) , "item" => $sede->nome ])
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <p> Sem Sedes cadastradas</p>
                        @endforelse

                    </tbody>
                </table>
            </div>
        
    </div>
</div>

<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script src="{{ asset('js/dataTables/datatables.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#mySedeTable').DataTable({
            language: {
                url:'/js/dataTables/pt_br.json'
            }
        });

    });
</script>
@if (session("sede.store"))

<script>
   Swal.fire({
   title: "Sede Criado Com Sucesso !",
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

@if (session("sede.update"))
   <script>
       Swal.fire({
       title: "Sede Editado Com Sucesso!",
       icon: "success",
       draggable: true,
       timer: 1500
       });
   </script>
@endif
@if (session("sede.destroy"))
   <script>
       Swal.fire({
       title: "Sede Eliminado Com Sucesso!",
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
