@extends('users.perfil')
@section('title', 'Datalhes')
@section('perfil')
<div class="container-fluid">
    <div class="row">
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Header with breadcrumb -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="cursos.html" class="text-success">Meus Cursos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detalhes do Curso</li>
                    </ol>
                </nav>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button class="btn btn-sm btn-success">
                        <i class="fas fa-certificate me-1"></i> Certificado
                    </button>
                </div>
            </div>

            <!-- Course Header -->
            <div class="card border-success mb-4">
                <div class="card-header bg-success text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-0">Formação Bíblica</h2>
                            <p class="mb-0">Estudo aprofundado das Sagradas Escrituras</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-light text-success fs-6">Em Andamento</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-tie text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Instrutor</h6>
                                    <p class="mb-0">Pe. João da Silva</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-alt text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Período</h6>
                                    <p class="mb-0">15/03/2024 - 15/09/2024</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-tachometer-alt text-success fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-0">Progresso</h6>
                                    <div class="progress mt-1" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small>65% completo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Content -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- About the Course -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-info-circle me-2"></i>Sobre o Curso</h5>
                        </div>
                        <div class="card-body">
                            <p>Este curso oferece um estudo aprofundado da Bíblia Sagrada, desde os textos do Antigo Testamento até os escritos do Novo Testamento, com enfoque na interpretação à luz da Tradição da Igreja.</p>
                            <h6 class="mt-4 text-success">Objetivos de Aprendizado:</h6>
                            <ul>
                                <li>Compreender a estrutura e divisão da Bíblia</li>
                                <li>Identificar os principais gêneros literários bíblicos</li>
                                <li>Conhecer o contexto histórico dos textos sagrados</li>
                                <li>Aprender os princípios da interpretação católica</li>
                                <li>Aplicar os ensinamentos bíblicos na vida espiritual</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Modules -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-list-ol me-2"></i>Módulos do Curso</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <!-- Module 1 -->
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">1. Introdução à Sagrada Escritura</h6>
                                            <small class="text-muted">5 aulas • 2 horas de conteúdo</small>
                                        </div>
                                        <span class="badge bg-success rounded-pill">Completo</span>
                                    </div>
                                </div>
                                
                                <!-- Module 2 -->
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">2. Pentateuco: Os cinco livros de Moisés</h6>
                                            <small class="text-muted">8 aulas • 3 horas de conteúdo</small>
                                        </div>
                                        <span class="badge bg-success rounded-pill">Completo</span>
                                    </div>
                                </div>
                                
                                <!-- Module 3 -->
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">3. Livros Históricos e Sapienciais</h6>
                                            <small class="text-muted">6 aulas • 2.5 horas de conteúdo</small>
                                        </div>
                                        <span class="badge bg-warning rounded-pill">Em Progresso</span>
                                    </div>
                                </div>
                                
                                <!-- Module 4 -->
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">4. Profetas e Literatura Profética</h6>
                                            <small class="text-muted">7 aulas • 3 horas de conteúdo</small>
                                        </div>
                                        <span class="badge bg-secondary rounded-pill">Não Iniciado</span>
                                    </div>
                                </div>
                                
                                <!-- Module 5 -->
                                <div class="list-group-item border-bottom-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">5. Novo Testamento: Evangelhos e Atos</h6>
                                            <small class="text-muted">10 aulas • 4 horas de conteúdo</small>
                                        </div>
                                        <span class="badge bg-secondary rounded-pill">Não Iniciado</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar with Resources -->
                <div class="col-lg-4">
                    <!-- Continue Learning -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-play-circle me-2"></i>Continuar Aprendizado</h5>
                        </div>
                        <div class="card-body text-center">
                            <a href="#" class="btn btn-outline-success w-100">
                                <i class="fas fa-book-open me-1"></i> Material de Apoio
                            </a>
                        </div>
                    </div>

                    <!-- Resources -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-file-alt me-2"></i>Recursos do Curso</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-pdf text-danger me-3"></i>
                                        <span>Guia de Estudo Completo.pdf</span>
                                    </div>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-link text-primary me-3"></i>
                                        <span>Links de Referência Bíblica</span>
                                    </div>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-word text-primary me-3"></i>
                                        <span>Exercícios Práticos.docx</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Instructor -->
                    <div class="card border-success">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 text-success"><i class="fas fa-user-tie me-2"></i>Sobre o Instrutor</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <img src="https://images.unsplash.com/photo-1600180758890-6b94519a8ba6?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80" 
                                     class="rounded-circle mb-3" 
                                     width="100" 
                                     alt="Instrutor">
                                <h5>Pe. João da Silva</h5>
                                <p class="text-muted">Doutor em Teologia Bíblica</p>
                            </div>
                            <p>Sacerdote há 15 anos, professor de Sagrada Escritura no Seminário Diocesano, autor de 3 livros sobre exegese bíblica.</p>
                            <a href="#" class="btn btn-outline-success w-100 mt-2">
                                <i class="fas fa-envelope me-1"></i> Enviar Mensagem
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection