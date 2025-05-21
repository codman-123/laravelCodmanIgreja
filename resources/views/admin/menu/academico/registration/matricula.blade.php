@extends('admin.layout')

@section('title', 'Matrículas : Acadêmico')

@section('content')

    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
        {{-- @include('components.academico.matricula.excluir.excluir') --}}
        {{-- @include('components.academico.matricula.modal_matricula') --}}

        <div class="modal fade" id="modalCurso" tabindex="-1" aria-labelledby="modalCursoLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title text-success fw-bold" id="modalCursoLabel">Novo Registro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    @include('admin.menu.academico.registration.create.index')
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-success fw-bold">Matrículas</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Acadêmico</li>
                    <li class="breadcrumb-item active" aria-current="page">Matrículas</li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="car">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <!-- Campo de pesquisa -->
                {{-- <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput"> --}}

                <!-- Seletor de tipo de pesquisa -->
                {{-- <select class="form-select form-select-sm me-2" id="searchType">
                    <option value="id">ID</option>
                    <option value="name">Nome</option>
                </select> --}}

                <!-- Botão para pesquisa -->
                {{-- <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button"
                    id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button> --}}

            </div>

            @include('components.academico.matricula.botao_matricula')

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="myTable">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Aluno</th>
                            <th scope="col">Turma</th>
                            <th scope="col">Custo total</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($registrations as $registration)

                            <tr>
                                <td>{{ $registration->id }}</td>
                                <td>{{ $registration->aluno->nome }}</td>
                                <td>A{{ $registration->turma->id }}</td>
                                <td>{{ number_format($registration->valor, '2', ',', '.') }}Kz</td>
                                <td>
                                    <span
                                        class="badge {{ ($registration->status == 'Aprovado' ? 'bg-success' : 'bg-warning') }}">{{ $registration->status }}</span>
                                </td>
                                <td class="d-flex justify-content-center align-items-center">
                                    <div class="dropdown action-dropdown">
                                        <button class="btn btn-sm btn-icon" type="button" id="dropdownMenuButton1"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                            <li>
                                                <a class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit{{ $registration->id }}">
                                                    <i class="fas fa-edit me-2 text-primary"></i> Editar
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#removeModal{{ $registration->id }}">
                                                    <i class="fas fa-trash-alt me-2 text-danger"></i> Remover
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="removeModal{{ $registration->id }}" tabindex="-1"
                                aria-labelledby="removeModalLabel{{ $registration->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="removeModalLabel{{ $registration->id }}">Confirmar
                                                Exclusão</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Tem certeza que deseja excluir?</p>
                                            <p class="text-danger"><small>Esta ação não pode ser desfeita.</small></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancelar</button>
                                            <a
                                                href="{{ route('admin.menu.academic.registration.remove', ['id' => $registration->id]) }}"><button
                                                    type="button" class="btn btn-danger">Remover</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- modalEdit --}}
                            <div class="modal fade" id="modalEdit{{ $registration->id }}" tabindex="-1"
                                aria-labelledby="modalEdit{{ $registration->id }}Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title text-success fw-bold"
                                                id="modalEdit{{ $registration->id }}Label">Editar dados</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Fechar"></button>
                                        </div>
                                        @include('admin.menu.academico.registration.edit.index')
                                    </div>
                                </div>
                            </div>

                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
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
    </style>
@endpush
