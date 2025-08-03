@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 4){
        $extends = 'users.aluno.layout_aluno';
    }
    if (auth()->user()->nivel_acesso_id === 5){
        $extends = 'users.membro.layout_membro';
    }
     if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }
    if (auth()->user()->nivel_acesso_id === 4){
        $extends = 'users.aluno.layout_aluno';
    }
    $solicitacoes = auth()->user()->solicitacoesRecebidas;
    $columnName = "Emissor";
    if(request()->path() == 'usuarios/solicitacoes/enviadas'){
        $solicitacoes = auth()->user()->solicitacoesEnviadas;
        $columnName = "Destinatário";
    }
@endphp

@extends($extends)
@section('title', 'Solicitações - Painel ')

@section('content')
<div class="container-fluid">
    


<!--  Modal de Notification -->  
<div class="modal fade" id="modalNotification" tabindex="-1" aria-labelledby="deleteModalLabel2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-md">
        <form action="{{ route('membro.store')}}" method="post" id="formSolicitacoes" >
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Solicitação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="#">Título</label>
                        <input  id="titulo" class="form-control" type="text" name="titulo" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="#">Descrição</label>
                        <textarea id="descricao" required class="form-control" name="descricao" cols="30" rows="7">
                        </textarea>
                    </div>
                    <div class="form-group">
                        <label for="#">Destinatário</label>
                        <select required name="destinatario_id" id="" class="form-select">
                            <option selected disabled>Destinatário</option>
                            @foreach ($users as $user )
                                <option class="destinatariosOptions" value="{{ $user->id}}" >{{$user->name}} {{$user->sobrenome}} ({{$user->nivel_acesso->nome}}) </option>
                            @endforeach
                        </select>
                    </div>
                    @can('secretario')
                         <div class="form-group">
                        <label for="#">Status</label>
                        <select required name="status" id="" class="form-select">
                            <option selected disabled>Status</option>
                            <option class="statusOptions" value="pendente">Pendente</option>
                            <option class="statusOptions" value="aceite">Aceite</option>
                            <option class="statusOptions" value="rejeitada">Rejeitada</option>
                        </select>
                    </div>
                    @endcan
                
                @can('presidente')
                    
                 <div class="form-group">
                        <label for="#">Status</label>
                        <select required name="status" id="" class="form-select">
                            <option selected disabled>Status</option>
                            <option class="statusOptions" value="pendente">Pendente</option>
                            <option class="statusOptions" value="aceite">Aceite</option>
                            <option class="statusOptions" value="rejeitada">Rejeitada</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="#">Sede</label>
                        <select required name="sede_id" id="" class="form-select">
                            <option selected disabled>Sede</option>
                          @foreach (\App\Models\Sede::all() as $sede )
                          
                              <option class="sedesOptions" value="{{ $sede->id}}">{{ $sede->nome}}</option>
                          @endforeach
                        </select>
                    </div>
                    
                
                @endcan
                @cannot('presidente')
                    <input type="hidden" name="status" value="pendente">
                    <input type="hidden" name="sede_id" value="{{ auth()->user()->sede_id}}">
                @endcannot
                <input type="hidden" name="emissor_id" value="{{ auth()->user()->id}}">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Confirmar</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </form>
    </div>
</div>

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
        <h2 class="text-success fw-bold">Visualizar</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item  "><a  style="color : {{ request()->path() == 'usuarios/solicitacoes/enviadas' ? '' : 'gray'; }}" href="{{ route('membro.solicitacoes',['enviadas'])}}">Solicitacoes Enviadas</a></li>
                <li class="breadcrumb-item " aria-current="page"><a style="color : {{ request()->path() == 'usuarios/solicitacoes/recebidas' ? '' : 'gray'; }}" href="{{route('membro.solicitacoes',['recebidas'])}}">Respostas Recebidas</a></li>
            </ol>
        </nav>
    </div>
</div>


<div class="card">
    @cannot('presidente')
    <div class="card-header d-flex justify-content-between align-items-center">
        <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalNotification">
            <i class="fas fa-plus-circle me-1"></i> Fazer Solicitação
        </button>
    </div>
    @endcannot
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="myDocsTable">
                <thead>
                
                        <th scope="col">ID</th>
                        <th scope="col">titulo</th>
                        <th scope="col">Status</th>
                        @can('presidente')
                            <th scope="col">Sede</th>
                        @endcan                            
                        <th scope="col">{{$columnName}}</th>
                        <th scope="col" class="text-center">Ações</th>
                    </thead>
                
                    
                    @foreach ($solicitacoes as $solicitacao )
                    <tr>
                        <td>
                            {{$solicitacao->id}}
                        </td>
                        <td>
                            {{$solicitacao->titulo}}
                        </td>
                       <td>
                            {{$solicitacao->status}}
                        </td>
                         @can('presidente')
                            <td>
                                {{$solicitacao->sede->nome}}
                            </td>
                        @endcan
                       
                        <td>
                            {{ $columnName == "Emissor" ? $solicitacao->emissor->name." ".$solicitacao->emissor->sobrenome : $solicitacao->destinatario->name." ".$solicitacao->destinatario->sobrenome }}
                        </td>
                       
                        <td class="d-flex justify-content-center align-items-center">
                            <div class="dropdown action-dropdown">
                                <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                    @can('editar-solicitacao',$solicitacao)
                                        <li>
                                            <button type="button" data-solicitacao='@json($solicitacao)' onclick="editarSolicitacao(this,'{{ route('membro.update',[$solicitacao->id])}}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalNotification">
                                                <i class="fas fa-edit me-2 text-primary"></i> Editar
                                            </button>
                                        </li>
                                    @endcan
                                    <li>
                                        <button type="button"  onclick="visualizarDescricaoDaSolicitacao('{{ $solicitacao->descricao }}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modaldeVisualizacao">
                                            <i class="fas fa-eye me-2 text-primary"></i> Descrição
                                        </button>
                                    </li>
                                    @if (request()->path() == 'usuarios/solicitacoes/recebidas')
                                        @can('presidente')
                                           <li>
                                            <button type="button" data-solicitacao='@json($solicitacao)' onclick="responderSolicitacao(this,'{{ route('membro.store') }}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalNotification">
                                                <i class="fas fa-comment me-2 text-primary"></i> Responder
                                            </button>
                                        </li>
                                        @endcan
                                        
                                        @can('secretario')
                                        <li>
                                            <button type="button" data-solicitacao='@json($solicitacao)' onclick="responderSolicitacao(this,'{{ route('membro.store') }}')" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalNotification">
                                                <i class="fas fa-comment me-2 text-primary"></i> Responder
                                            </button>
                                        </li>
                                        @endcan
                                    @endif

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
@if (session("grupo.store"))
<script>
   Swal.fire({
   title: "Grupo Criado Com Sucesso !",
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
@if (session("grupo.destroy"))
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
