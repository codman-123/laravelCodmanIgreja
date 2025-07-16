@extends('users.aluno.layout_aluno')

@section('title', 'Notificações - Painel do Aluno')

@section('content')
<style>
    .notificacao-nova {
        background: #43b97f !important;
        color: #fff !important;
    }
    .notificacao-nova td, .notificacao-nova th {
        color: #fff !important;
    }
    .notificacao-titulo,
    .notificacao-icone {
        color: #43b97f !important;
        font-weight: bold;
    }
    .notificacao-nova .notificacao-titulo,
    .notificacao-nova .notificacao-icone {
        color: #fff !important;
    }
    .badge.bg-warning {
        background: #ffc107 !important;
        color: #222 !important;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bell me-2"></i>
                        Minhas Notificações
                    </h5>
                    <div>
                        <button class="btn btn-outline-success btn-sm" id="marcar-todas-lidas-page">
                            <i class="fas fa-check-double me-1"></i>
                            Marcar todas como lidas
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($notificacoes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">Tipo</th>
                                        <th>Notificação</th>
                                        <th width="150">Data</th>
                                        <th width="100">Status</th>
                                        <th width="100">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($notificacoes as $notificacao)
                                        <tr class="{{ $notificacao->lida ? '' : 'notificacao-nova' }}" data-id="{{ $notificacao->id }}">
                                            <td>
                                                <i class="{{ $notificacao->icone }} fa-lg notificacao-icone"></i>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong class="notificacao-titulo">
                                                        {{ $notificacao->titulo }}
                                                    </strong>
                                                    <br>
                                                    <small class="text-muted">{{ $notificacao->mensagem }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $notificacao->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                @if($notificacao->lida)
                                                    <span class="badge bg-success">Lida</span>
                                                @else
                                                    <span class="badge bg-warning">Nova</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    @if(!$notificacao->lida)
                                                        <button class="btn btn-outline-light" onclick="marcarComoLida({{ $notificacao->id }})" title="Marcar como lida">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    @endif
                                                    @if($notificacao->link)
                                                        <a href="{{ $notificacao->link }}" class="btn btn-outline-light" title="Ver detalhes">
                                                            <i class="fas fa-external-link-alt"></i>
                                                        </a>
                                                    @endif
                                                    <button class="btn btn-outline-danger" onclick="excluirNotificacao({{ $notificacao->id }})" title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-3">
                            {{ $notificacoes->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhuma notificação encontrada</h5>
                            <p class="text-muted">Você não tem notificações no momento.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Função para marcar notificação como lida
    function marcarComoLida(id) {
        fetch(`{{ url('notificacoes/marcar-lida') }}/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Erro ao marcar como lida:', error));
    }

    // Função para excluir notificação
    function excluirNotificacao(id) {
        if (confirm('Tem certeza que deseja excluir esta notificação?')) {
            fetch(`{{ url('notificacoes') }}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => console.error('Erro ao excluir notificação:', error));
        }
    }

    // Marcar todas como lidas
    document.getElementById('marcar-todas-lidas-page').addEventListener('click', function() {
        fetch('{{ route("notificacoes.marcar-todas-lidas") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Erro ao marcar todas como lidas:', error));
    });
</script>
@endpush
@endsection

@php
function getTipoClass($tipo) {
    switch($tipo) {
        case 'success': return 'text-success';
        case 'warning': return 'text-warning';
        case 'danger': return 'text-danger';
        default: return 'text-info';
    }
}
@endphp 