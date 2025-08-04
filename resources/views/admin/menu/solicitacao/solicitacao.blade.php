@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2) {
        $extends = 'secretario.admin-secretario';
    }
@endphp

@extends($extends)

@section('title', 'Dashboard - Solicitações')

@section('content')

<link style="display: none" rel="stylesheet" href="{{ asset('js/dataTables/datatables.min.css') }}">
<div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
    @include('components.solicitacao.modal_solicitacao')
</div>

<!-- Modal de Visualização -->
<div class="modal fade" id="modalDescricaoSolicitacao" tabindex="-1" aria-labelledby="modalDescricaoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDescricaoLabel">Detalhes da Solicitação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row" id="modal_body">
                <p><strong>Título:</strong> <span id="solicitacao_titulo"></span></p>
                <p><strong>Descrição:</strong> <span id="solicitacao_descricao"></span></p>
                <p><strong>Departamento:</strong> <span id="solicitacao_departamento"></span></p>
                <p><strong>Sede:</strong> <span id="solicitacao_sede"></span></p>
                <p><strong>Emissor:</strong> <span id="solicitacao_emissor"></span></p>
                <p><strong>Destinatário:</strong> <span id="solicitacao_destinatario"></span></p>
                <p><strong>Status:</strong> <span id="solicitacao_status"></span></p>
                <p><strong>Data de Criação:</strong> <span id="solicitacao_data_criacao"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-success fw-bold">Solicitações</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Solicitações</a></li>
                <li class="breadcrumb-item active" aria-current="page">Gerenciar</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                @if (auth()->user()->nivel_acesso_id != 2)
                    @include('components.solicitacao.botao_solicitacao')
                @endif
                @include('components.solicitacao.filtro_pdf')
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="mySolicitacaoTable">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Título</th>
                                <th scope="col">Emissor</th>
                                <th scope="col">Destinatário</th>
                                <th scope="col">Departamento</th>
                                <th scope="col">Sede</th>
                                <th scope="col">Status</th>
                                <th scope="col">Data de Criação</th>
                                <th scope="col" class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($solicitacoes as $solicitacao)
                                <tr>
                                    <td>{{ $solicitacao->id }}</td>
                                    <td>{{ $solicitacao->titulo }}</td>
                                    <td>{{ $solicitacao->emissor->name }}</td>
                                    <td>{{ $solicitacao->destinatario->name }}</td>
                                    <td>{{ $solicitacao->departamento->nome }}</td>
                                    <td>{{ $solicitacao->sede->nome }}</td>
                                    <td>
                                        <span class="badge {{ $solicitacao->status == 'aceite' ? 'bg-success' : ($solicitacao->status == 'rejeitada' ? 'bg-danger' : 'bg-warning') }}">
                                            {{ ucfirst($solicitacao->status) }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($solicitacao->created_at)->format('d/m/Y H:i') }}</td>
                                    <td class="d-flex justify-content-center align-items-center">
                                        <div class="dropdown action-dropdown">
                                            <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton{{ $solicitacao->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $solicitacao->id }}">
                                                <li>
                                                    <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#modalDescricaoSolicitacao"
                                                            onclick="visualizarSolicitacao({
                                                                id: '{{ $solicitacao->id }}',
                                                                titulo: '{{ $solicitacao->titulo }}',
                                                                descricao: '{{ $solicitacao->descricao }}',
                                                                departamento: '{{ $solicitacao->departamento->nome }}',
                                                                sede: '{{ $solicitacao->sede->nome }}',
                                                                emissor: '{{ $solicitacao->emissor->name }}',
                                                                destinatario: '{{ $solicitacao->destinatario->name }}',
                                                                status: '{{ ucfirst($solicitacao->status) }}',
                                                                data_criacao: '{{ \Carbon\Carbon::parse($solicitacao->created_at)->format('d/m/Y H:i') }}'
                                                            })">
                                                        <i class="fas fa-eye me-2 text-primary"></i> Visualizar
                                                    </button>
                                                </li>
                                                @if (auth()->user()->nivel_acesso_id == 1 || auth()->user()->nivel_acesso_id == 2)
                                                    @if ($solicitacao->status == 'pendente' && $solicitacao->destinatario_id == auth()->user()->id)
                                                        <li>
                                                            <form action="{{ route('admin.solicitacao.aprovar', $solicitacao->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="dropdown-item" onclick="return confirm('Deseja aprovar esta solicitação?')">
                                                                    <i class="fas fa-check me-2 text-success"></i> Aprovar
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('admin.solicitacao.rejeitar', $solicitacao->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="dropdown-item" onclick="return confirm('Deseja rejeitar esta solicitação?')">
                                                                    <i class="fas fa-times me-2 text-danger"></i> Rejeitar
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                @endif
                                                @if ($solicitacao->status == 'aceite' && ($solicitacao->emissor_id == auth()->user()->id || $solicitacao->destinatario_id == auth()->user()->id))
                                                    <li>
                                                        <a href="{{ route('admin.solicitacao.pdf', $solicitacao->id) }}" class="dropdown-item">
                                                            <i class="fas fa-file-pdf me-2 text-info"></i> Gerar PDF
                                                        </a>
                                                    </li>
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
    </div>
</div>

<script src="{{ asset('js/datatables.min.js') }}"></script>
<script src="{{ asset('js/sweetalert2.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#mySolicitacaoTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json'
            }
        });
    });

    function visualizarSolicitacao(data) {
        $('#solicitacao_titulo').text(data.titulo);
        $('#solicitacao_descricao').text(data.descricao);
        $('#solicitacao_departamento').text(data.departamento);
        $('#solicitacao_sede').text(data.sede);
        $('#solicitacao_emissor').text(data.emissor);
        $('#solicitacao_destinatario').text(data.destinatario);
        $('#solicitacao_status').text(data.status);
        $('#solicitacao_data_criacao').text(data.data_criacao);
    }
</script>

@if (session('solicitacao.store'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Solicitação Criada Com Sucesso!',
            timer: 1500,
            showConfirmButton: false
        });
    </script>
@endif

@if (session('solicitacao.aprovar'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Solicitação Aprovada Com Sucesso!',
            timer: 1500,
            showConfirmButton: false
        });
    </script>
@endif

@if (session('solicitacao.rejeitar'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Solicitação Rejeitada Com Sucesso!',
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

@endsection

@push('styles')
<style>
    .erro {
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
