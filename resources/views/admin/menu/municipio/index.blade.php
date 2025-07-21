@extends('admin.layout')

@section('title', 'Dashboard - Municípios')

@push('styles')
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
    <style>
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

        /* Aumentar o tamanho do campo de pesquisa */
        #searchInput {
            width: 300px; /* Ajuste o valor conforme necessário */
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
        @include('components.municipio.excluir.excluir')
        @include('components.municipio.modal_municipio')
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-success fw-bold">Municípios</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.menu.municipio.index') }}">Municípios</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Listagem</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <!-- Formulário de pesquisa -->
                <div class="d-flex align-items-center">
                    <input type="text" id="searchInput" class="form-control me-2" placeholder="Pesquisar..." value="{{ request('search') }}">
                    <select id="searchType" class="form-select form-select-sm me-2">
                        <option value="id" {{ request('search_type') == 'id' ? 'selected' : '' }}>ID</option>
                        <option value="name" {{ request('search_type') == 'name' ? 'selected' : '' }}>Nome</option>
                    </select>
                    <button class="btn btn-success btn-sm d-flex flex-row align-items-center" id="searchButton">
                        <i class="fas fa-search me-1"></i> Pesquisar
                    </button>
                </div>

                <!-- Filtro por província -->
                <select id="provinciaFilter" class="form-select form-select-sm me-2 ms-3">
                    <option value="">Todas as Províncias</option>
                    @foreach ($provincias as $provincia)
                        <option value="{{ $provincia->id }}" {{ request('provincia_id') == $provincia->id ? 'selected' : '' }}>
                            {{ $provincia->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            @include('components.municipio.botao_municipio')
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="municipiosTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Província</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables Core -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <!-- DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inicializar DataTable uma única vez
            var table = $('#municipiosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.menu.municipio.index") }}', // Corrigido para a rota de busca
                    type: 'GET',
                    data: function(d) {
                        d.search = $('#searchInput').val();
                        d.search_type = $('#searchType').val() || 'name';
                        d.provincia_id = $('#provinciaFilter').val();
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'nome', name: 'nome' },
                    { data: 'provincia_nome', name: 'provincia_nome' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/2.1.8/i18n/pt-BR.json'
                }
            });

            // Manipular clique no botão de pesquisa
            $('#searchButton').on('click', function(e) {
                e.preventDefault();
                table.ajax.reload();
            });

            // Recarregar tabela ao mudar o tipo de busca ou filtro de província
            $('#searchType, #provinciaFilter').on('change', function() {
                table.ajax.reload();
            });

            // Recarregar tabela ao pressionar Enter no campo de pesquisa
            $('#searchInput').on('keypress', function(e) {
                if (e.which === 13) { // Código da tecla Enter
                    e.preventDefault();
                    table.ajax.reload();
                }
            });
        });
    </script>
@endpush