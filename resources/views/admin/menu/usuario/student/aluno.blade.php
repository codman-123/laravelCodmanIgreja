@extends('admin.layout')

@section('title', 'Alunos : Dashboard')

@section('content')

    <div class="container-fluid d-flex flex-column justify-content-center align-items-center mt-4 mb-4">
        {{-- @include('components.usuario.aluno.excluir.excluir') --}}
        {{-- @include('components.usuario.aluno.modal_aluno') --}}

        <div class="modal fade" id="modalCreate" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title text-success fw-bold" id="modalCreateLabel">Novo Registro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    @include('admin.menu.usuario.student.create.index')
                </div>
            </div>
        </div>


    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-success fw-bold">Aluno</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">Administração</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Alunos</li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="car"> {{-- card - causando bug --}}
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                {{-- <!-- Campo de pesquisa -->
                <input type="text" class="form-control me-2" placeholder="Pesquisar..." id="searchInput">

                <!-- Seletor de tipo de pesquisa -->
                <select class="form-select form-select-sm me-2" id="searchType">
                    <option value="id">ID</option>
                    <option value="name">Nome</option>
                </select>

                <!-- Botão para pesquisa -->
                <button class="btn btn-primary btn-sm d-flex flex-row align-items-center" type="button" id="searchButton">
                    <i class="fas fa-search me-1"></i> Pesquisar
                </button>--}}

            </div>

            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="fas fa-plus-circle me-1"></i> Novo Registro
            </button>

        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="myTable">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome Completo</th>
                            <th scope="col">BI</th>
                            <th scope="col">Data de Nascimento</th>
                            <th scope="col">Idade</th>
                            <th scope="col">Endereço</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Sede</th>
                            {{-- <th scope="col">Nível_Acesso</th> --}}
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($students as $student)

                            <tr>
                                <td scope="col">{{ $student->id }}</td>
                                <td scope="col">{{ $student->nome }}</td>
                                <td scope="col">{{ $student->bi }}</td>
                                <td scope="col">{{ date('d-m-Y', strtotime($student->data_nascimento)) }}</td>
                                <td scope="col">{{ date('Y') - date('Y', strtotime($student->data_nascimento)) }}</td>
                                <td scope="col">{{ $student->endereco }}</td>
                                <td scope="col">{{ $student->telefone }}</td>
                                <td scope="col">{{ $student->email }}</td>
                                <td scope="col">{{ $student->tipo }}</td>
                                <td scope="col">{{ $student->sede_name }}</td>
                                <td>
                                    <span
                                        class="badge {{ ($student->status == 'Ativo' ? 'bg-success' : 'bg-danger') }}">{{ $student->status }}</span>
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
                                                    data-bs-target="#modalEdit{{ $student->id }}">
                                                    <i class="fas fa-edit me-2 text-primary"></i> Editar
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#removeModal{{ $student->id }}">
                                                    <i class="fas fa-trash-alt me-2 text-danger"></i> Remover
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="removeModal{{ $student->id }}" tabindex="-1"
                                aria-labelledby="removeModalLabel{{ $student->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="removeModalLabel{{ $student->id }}">Confirmar Exclusão
                                            </h5>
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
                                            <a href="{{ route('admin.menu.user.student.remove', ['id' => $student->id]) }}"><button
                                                    type="button" class="btn btn-danger">Remover</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- modalEdit --}}
                            <div class="modal fade" id="modalEdit{{ $student->id }}" tabindex="-1"
                                aria-labelledby="modalEdit{{ $student->id }}Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title text-success fw-bold" id="modalEdit{{ $student->id }}Label">
                                                Editar dados</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Fechar"></button>
                                        </div>
                                        @include('admin.menu.usuario.student.edit.index')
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
