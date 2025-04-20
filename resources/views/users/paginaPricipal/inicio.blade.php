@extends('users.layout')
@section('title', 'Inicio')
@section('conteudo')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4">Junte-se à Nossa Juventude em Cristo</h1>
                    <p class="lead mb-5">"Mas os que esperam no Senhor renovarão as suas forças; subirão com asas como águias; correrão e não se cansarão; caminharão e não se fatigarão." (Isaías 40:31)</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-people-fill me-2"></i> Participar
                        </a>
                        <a href="#" class="btn border-t-cyan-100 btn-lg px-4">
                            Nossas Atividades <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <img src="caminho/para/logo-juventude.png" alt="Juventude Cristã" height="60" class="mb-4">
                    <figure class="mt-5">
                        <blockquote class="blockquote">
                            <p class="fs-2 fst-italic">"A juventude é a esperança da Igreja. Vocês são os missionários entusiastas que podem levar o amor de Cristo aos corações mais necessitados."</p>
                        </blockquote>
                        <figcaption class="mt-4">
                            <img src="caminho/para/lider-juventude.jpg" alt="Padre João Silva" class="rounded-circle border border-3 border-primary" width="60">
                            <div class="d-flex align-items-center justify-content-center mt-3">
                                <div class="fw-bold">Padre João Silva</div>
                                <div class="mx-2">•</div>
                                <div class="text-muted">Coordenador da Pastoral Juvenil</div>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row text-center">
                <div class="col-md-4 mb-5 mb-md-0">
                    <div class="display-4 fw-bold mb-3 text-primary">1,200+</div>
                    <p class="text-muted">Jovens participantes</p>
                </div>
                <div class="col-md-4 mb-5 mb-md-0">
                    <div class="display-4 fw-bold mb-3 text-primary">52</div>
                    <p class="text-muted">Encontros anuais</p>
                </div>
                <div class="col-md-4">
                    <div class="display-4 fw-bold mb-3 text-primary">18</div>
                    <p class="text-muted">Cursos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2">Participação</span>
                    <h2 class="display-5 fw-bold mb-3">Envolva-se com Nossa Juventude</h2>
                    <p class="lead text-muted">Escolha como deseja participar e contribuir para o crescimento espiritual da nossa comunidade juvenil.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="card pricing-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="h5 text-success">Membro Ativo</h3>
                            <div class="d-flex align-items-baseline my-4">
                                <span class="display-4 fw-bold">Grátis</span>
                            </div>
                            <p class="text-muted mb-4">Para jovens que desejam participar regularmente das atividades.</p>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Acesso a todos os encontros semanais</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Participação em grupos de oração</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Retiros espirituais com desconto</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Materiais de estudo básicos</li>
                            </ul>
                            <a href="#" class="btn btn-outline-success w-100">Quero Participar</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card pricing-card h-100 border-0 bg-primary text-white">
                        <div class="card-body p-4">
                            <h3 class="h5 text-warning">Colaborador</h3>
                            <div class="d-flex align-items-baseline my-4">
                                <span class="display-4 fw-bold">Contribuição</span>
                            </div>
                            <p class="text-white opacity-75 mb-4">Para quem deseja apoiar nosso trabalho e ter benefícios especiais.</p>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Todos os benefícios do Membro Ativo</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Acesso a encontros exclusivos</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Retiros espirituais gratuitos</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Materiais de estudo completos</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Encontros com orientadores espirituais</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Certificado de participação</li>
                            </ul>
                            <a href="#" class="btn btn-warning w-100">Quero Apoiar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2">Formação com propósito</span>
                    <h2 class="display-5 fw-bold mb-3">Cursos para transformar vidas</h2>
                    <p class="lead text-muted">Somos um grupo de jovens comprometidos com a fé e a educação. Oferecemos cursos e vivências que unem conhecimento, espiritualidade e propósito para ajudar no crescimento pessoal e coletivo.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="feature-icon me-4">
                                    <i class="bi bi-book-fill"></i>
                                </div>
                                <div>
                                    <h4 class="h5 mb-2">Estudos Bíblicos</h4>
                                    <p class="text-muted mb-0">Aprofundamento nas Escrituras com aulas acessíveis e guiadas por jovens apaixonados pela Palavra.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="feature-icon me-4">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div>
                                    <h4 class="h5 mb-2">Formações em grupo</h4>
                                    <p class="text-muted mb-0">Encontros semanais para discutir temas da fé, compartilhar experiências e crescer em comunidade.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="feature-icon me-4">
                                    <i class="bi bi-lightbulb-fill"></i>
                                </div>
                                <div>
                                    <h4 class="h5 mb-2">Workshops temáticos</h4>
                                    <p class="text-muted mb-0">Cursos práticos e inspiradores sobre temas como vocação, liderança cristã e espiritualidade no dia a dia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="feature-icon me-4">
                                    <i class="bi bi-heart-fill"></i>
                                </div>
                                <div>
                                    <h4 class="h5 mb-2">Missão e serviço</h4>
                                    <p class="text-muted mb-0">Projetos de impacto social e ações missionárias que colocam o amor ao próximo em prática.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
@endsection