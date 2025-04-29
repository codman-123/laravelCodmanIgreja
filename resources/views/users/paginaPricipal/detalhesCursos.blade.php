@extends('users.layout')
@section('title', 'Detalhes do Curso')

@section('conteudo')
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">Curso: Introdução à Sagrada Escritura</h1>
                <p class="lead mb-3">
                    Este curso oferece uma visão panorâmica da Bíblia, seus livros, contextos históricos e significados espirituais. Ideal para quem deseja iniciar sua jornada de estudo bíblico com profundidade e fé.
                </p>
                <p class="lead mb-5">
                    <strong>Local:</strong> Sala São Paulo<br>
                    <strong>Data de Início:</strong> 10/05/2025<br>
                    <strong>Duração:</strong> 6 horas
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
                        <li>Divisão e estrutura dos livros bíblicos</li>
                        <li>História da formação do Antigo e Novo Testamento</li>
                        <li>Como interpretar a Bíblia segundo a Igreja</li>
                        <li>Passagens chave e aplicações práticas</li>
                    </ul>

                    <hr>

                    <h6 class="fw-bold">Objetivos</h6>
                    <p>
                        Desenvolver nos participantes o gosto pela Palavra de Deus e capacitá-los para o uso correto das Escrituras em sua vivência cristã e no serviço à comunidade.
                    </p>

                    <div class="activity-meta mt-4">
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-tag me-1"></i> Bíblia
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success me-2">
                            <i class="fas fa-user me-1"></i> Instrutor: Pe. João Batista
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success">
                            <i class="fas fa-clock me-1"></i> 6 horas
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="" class="btn btn-outline-success">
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
