@extends('users.perfil')
@section('title', 'ActividadesPerfil')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Activities Grid -->
            <div class="row">
                    
                    <!-- Activity 1 - Missa -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{$actividade->nome}}</h5>
                            <span class="badge bg-light text-success">Descrição : {{$actividade->descricao}}</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-church fa-2x text-success me-3"></i>
                                <div>
                                    <h6 class="mb-0">{{$actividade->sede->nome}}</h6>
                                    <small class="text-muted">Local : {{$actividade->local}}</small>
                                </div>
                            </div>
                            <p class="card-text">Calendário e Horário</p>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-calendary me-1"></i> Data Início : {{$actividade->data_inicio}}
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-calendary me-1"></i> Data Fim: {{$actividade->data_fim}}
                            
                                </span>
                            </div>
                            <div class="activity-meta">
                                <span class="badge bg-success bg-opacity-10 text-success me-2">
                                    <i class="fas fa-clock me-1"></i> Horário Início : {{$actividade->horario_inicio}}
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-clock me-1"></i> Horário Fim: {{$actividade->horario_fim}}
                            
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                
             
            
            </div>
        </main>
    </div>
</div>
@endsection