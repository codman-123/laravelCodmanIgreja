@extends('users.perfil')
@section('title', 'ActividadesDetalhes')
@section('perfil')

<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            
            @forelse ($actividades as $actividade )
                <!-- Activity Header -->
                <div class="card border-success mb-4">
                    <div class="card-header bg-success text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-1">{{$actividade->nome}}</h2>
                                <p class="mb-0">{{$actividade->descricao}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                
                                    <i class="fas fa-calendar-day text-success fs-4 me-3"></i>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Data e Hora</h6>
                                        <p>Horário de início : {{$actividade->horario_inicio}}</p>
                                        <p>Horário de fim : {{$actividade->horario_fim}}</p>
                                        <p>Data de início : {{$actividade->data_inicio}}</p>
                                        <p>Data de fim : {{$actividade->data_fim}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-success fs-4 me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Local</h6>
                                        <p class="mb-0">{{$actividade->local}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-center">{{$actividades->onEachSide(5)->links('pagination::bootstrap-5')}}</p>
            @empty
                <p class="text-center"> Sem Actividades Disponíveis</p>
            @endforelse
        </main>
    </div>
</div>
@endsection