@extends('admin.layout')

@section('title', 'Dashboard - Acadêmico - Curso')

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css')}}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.academico.curso.excluir.excluir')
    @include('components.academico.curso.modal_curso')
</div>
<!--  Modal de Visualização -->  
    <div class="modal fade" id="modalDescricaoCursos" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel2">Descrição</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="descricao_curso"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Acadêmico</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Cursos</a></li>
                <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
            </ol>
        </nav>
    </div>
</div>


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">

                @include('components.academico.curso.botao_curso')

            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="myCursoTable">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nome</th>
                                <th scope="col">Descrição</th>
                                <th scope="col">Horário de Inicio</th>
                                <th scope="col">Horário de Fim</th>
                                <th scope="col">Status</th>
                                <th scope="col">Duração</th>
                                <th scope="col">Sede</th>
                                <th scope="col" class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cursos as $curso )
                            <tr>
                                <td>{{ $curso->id}}</td>
                                <td>{{ $curso->nome}}</td>
                                 <td>
                                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" onclick="visualizarDescricao('descricao_curso','{{ $curso->descricao}}')"  data-bs-target="#modalDescricaoCursos">Ver Descrição</button>
                                </td>
                               
                                <td>{{ $curso->horario_inicio}}</td>
                                <td>{{ $curso->horario_fim}}</td>

                                <td>
                                    <span class="badge bg-success">{{ $curso->status == "ativo" ? "Activo" : "Inactivo"}}</span>
                                </td>
                                <td>{{ $curso->duracao}}</td>
                                <td>{{ $curso->sede->nome}}</td>

                                <td class="d-flex justify-content-center align-items-center">
                                    <div class="dropdown action-dropdown">
                                        <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                            <li>
                                                <button onclick="onUpdateCurso(this)" value="{{ route('admin.menu.curso.edit',[$curso->id])}}" class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalCurso">
                                                    <i class="fas fa-edit me-2 text-primary"></i> Editar
                                                </button>
                                            </li>
                                            <li>
                                                @include('components.academico.curso.excluir.botao_excluir',[ "url" => route('admin.menu.curso.destroy',[$curso->id]), "item" => $curso->nome])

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
    </div>
</div>
<script src="{{ asset("js/cruds_sac.js")}}"></script>
<script src="{{ asset('js/dataTables/datatables.js')}}"></script>
<script src="{{ asset('js/sweetalert2.js')}}"></script>
<script>
    $(document).ready(function(){
        $('#myCursoTable').DataTable({
            language: {
                url:'/js/dataTables/pt_br.json'
            }
        });

    });
</script>
@if (session("curso.store"))
<script>
   Swal.fire({
      icon: 'success',
      title: 'Curso Criado Com Sucesso !',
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

@if (session("curso.update"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Curso Editado Com Sucesso!',
          timer: 1500,
          showConfirmButton: false
       });
   </script>
@endif
@if (session("curso.destroy"))
   <script>
       Swal.fire({
          icon: 'success',
          title: 'Curso Eliminado Com Sucesso!',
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
