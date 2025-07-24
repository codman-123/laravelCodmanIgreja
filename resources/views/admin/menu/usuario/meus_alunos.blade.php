@php
    $extends = 'admin.layout';
    if (auth()->user()->nivel_acesso_id === 2){
        $extends = 'secretario.admin-secretario';
    }else if(auth()->user()->nivel_acesso_id === 3){
        $extends = 'professores.admin-professor';
    }
@endphp
@extends($extends)
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Meus Alunos
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">
                            <i class="fas fa-info-circle"></i>
                            Sede: {{ $authUser->sede->nome ?? 'N/A' }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informações do Formador -->
                    <div class="alert alert-success">
                        <h5><i class="fas fa-user-tie"></i> Formador(a): {{ $authUser->name }} {{ $authUser->sobrenome }}</h5>
                        <p class="mb-0">
                            <strong>Turmas:</strong>
                            @foreach($turmas as $turma)
                                <span class="badge bg-success">{{ $turma->nome }}</span>
                            @endforeach
                        </p>
                    </div>

                    <!-- Filtros de Busca e Seleção de Turma -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('admin.menu.usuario.meus-alunos') }}" class="form-inline">
                                <div class="input-group mb-2">
                                    <select name="turma_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">Todas as turmas</option>
                                        @foreach($turmas as $turma)
                                            <option value="{{ $turma->id }}" {{ request('turma_id') == $turma->id ? 'selected' : '' }}>{{ $turma->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="input-group">
                                    <select name="searchType" class="form-select" style="max-width: 150px;">
                                        <option value="name" {{ request('searchType') == 'name' ? 'selected' : '' }}>Nome</option>
                                        <option value="email" {{ request('searchType') == 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="id" {{ request('searchType') == 'id' ? 'selected' : '' }}>ID</option>
                                    </select>
                                    <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Buscar
                                    </button>
                                    @if(request('search'))
                                        <a href="{{ route('admin.menu.usuario.meus-alunos') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpar
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-success">
                                <i class="fas fa-users"></i> Total: {{ $alunos->total() }} alunos
                            </span>
                        </div>
                    </div>

                    <!-- Tabela de Alunos -->
                    <div class="table-responsive">
                        <table class="table table-striped align-middle" style="background: #fff;">
                            <thead>
                                <tr>
                                    <th class="text-secondary">ID</th>
                                    <th class="text-secondary">Nome</th>
                                    <th class="text-secondary">Sobrenome</th>
                                    <th class="text-secondary">Email</th>
                                    <th class="text-secondary">Telefone</th>
                                    <th class="text-secondary">Turma</th>
                                    <th class="text-secondary">Município</th>
                                    <th class="text-secondary">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($alunos as $aluno)
                                    <tr>
                                        <td>{{ $aluno->id }}</td>
                                        <td>{{ $aluno->name }}</td>
                                        <td>{{ $aluno->sobrenome }}</td>
                                        <td>{{ $aluno->email }}</td>
                                        <td>{{ $aluno->telefone }}</td>
                                        <td>
                                            @foreach($aluno->matriculas as $matricula)
                                                @if($matricula->status == 'ativo')
                                                    {{ $matricula->turma->nome }}
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($aluno->municipio)
                                                {{ $aluno->municipio->nome }}, {{ $aluno->municipio->provincia->nome }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            {{ ucfirst($aluno->status) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center" style="background: #fff;">
                                            <span class="text-muted" style="font-size: 1.1em;">
                                                Nenhum aluno encontrado para suas turmas.
                                            </span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginação -->
                    <div class="d-flex justify-content-center">
                        {{ $alunos->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Inicializar tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endsection
