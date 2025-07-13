@extends('users.perfil')
@section('title', 'Cursos')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-success">Meus Cursos Religiosos</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-success">Todos</button>
                        <button type="button" class="btn btn-sm btn-outline-success">Em Andamento</button>
                        <button type="button" class="btn btn-sm btn-outline-success">Concluídos</button>
                    </div>
                </div>
            </div>

            <!-- Cursos Inscritos -->
            <div class="row">
               @forelse ($cursos as $curso )
                     <!-- Curso  -->
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">{{$curso->nome}}</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="fas fa-bible fa-3x text-success mb-2"></i>
                                    <p class="text-muted">{{$curso->descricao}}</p>
                                </div>
                                <ul class="list-group list-group-flush mb-3">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Progresso
                                        <span class="badge bg-success rounded-pill">65%</span>
                                    </li>
                                     <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Duração
                                        <span class="badge bg-success rounded-pill">{{$curso->duracao}}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Horário de Início
                                        <span>{{\Carbon\Carbon::parse($curso->horario_inico)->format('H:i')}}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Horário de Término
                                        <span>{{\Carbon\Carbon::parse($curso->horario_fim)->format('H:i')}}</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="d-grid gap-2">
                                    <a href="#" class="btn btn-outline-success">Continuar Curso</a>
                                    <a href="{{ route('painelUser.DashUserDetalhesCurso',[$curso->id]) }}" class="btn btn-link text-success">Ver Detalhes</a>
                                </div>
                            </div>
                        </div>
                    </div>

               @empty
                   <p class="lead text-center ">Sem Cursos Disponíveis</p>
               @endforelse
            </div>
        </main>
    </div>
</div>
@endsection