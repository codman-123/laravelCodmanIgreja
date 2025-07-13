@extends('users.layout')
@section('title', 'Detalhes do Curso')

@section('conteudo')
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Curso: {{$curso->nome}}</h1>
                <p class="lead mb-3">
                    {{$curso->descricao}}
                </p>
                <p class="lead mb-5">
                    <strong>Sede:</strong> {{$curso->sede->nome}}<br>
                    <strong>Data de Início:</strong> 10/05/2025<br>
                    <strong>Duração:</strong> {{$curso->duracao}}
                </p>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid pb-5">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card h-100 border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mais Sobre o Curso</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Conteúdo Programático</h6>
                    <ul>
                        @foreach ($curso->modulos as $modulo )
                            <li>{{$modulo->descricao}}</li>
                        @endforeach
                       
                    </ul>

                    <hr>


                    <div class="activity-meta mt-4">
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-tag me-1"></i> Bíblia
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-user me-1"></i> Instrutor: Pe. João Batista
                        </span>
                     
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('painelUser.DashUserCursos')}}" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-1"></i> Voltar
                        </a>
                        <a href="#" class="btn btn-success">
                            <i class="fas fa-edit me-1"></i> Fazer Inscrição
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
