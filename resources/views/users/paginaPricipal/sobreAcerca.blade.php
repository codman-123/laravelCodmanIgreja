@extends('users.layout')
@section('title', 'Detalhes da Atividade')

@section('conteudo')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg">
            <!-- Background decorative element -->
        </div>
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="alert alert-primary d-inline-block">
                        Novos cursos disponíveis! <a href="#" class="alert-link">Saiba mais →</a>
                    </div>
                    <h1 class="display-4 fw-bold mb-4">Crescimento espiritual através do conhecimento</h1>
                    <p class="lead mb-5">Oferecemos cursos e formações para fortalecer sua fé e compreensão dos ensinamentos sagrados.</p>
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        <a href="#" class="btn btn-primary btn-lg px-4">Inscreva-se</a>
                        <a href="#" class="btn btn-outline-primary btn-lg px-4">Saiba mais</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3">Conheça nossa liderança espiritual</h2>
                    <p class="lead text-muted">Nossa equipe é composta por dedicados líderes religiosos e educadores comprometidos com seu crescimento espiritual.</p>
                </div>
            </div>
            <div class="row g-4">
                <!-- Team Member 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" class="rounded-circle mb-3 team-card" alt="Padre João">
                            <h5 class="card-title mb-1">Padre João Carlos</h5>
                            <p class="text-primary mb-3">Diretor Espiritual</p>
                            <p class="card-text">Responsável pelos cursos de teologia e formação bíblica, com mais de 20 anos de experiência.</p>
                            <div class="mt-3">
                                <a href="#" class="btn btn-sm btn-outline-primary">Contato</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" class="rounded-circle mb-3 team-card" alt="Irmã Maria">
                            <h5 class="card-title mb-1">Irmã Maria Fernanda</h5>
                            <p class="text-primary mb-3">Coordenadora de Cursos</p>
                            <p class="card-text">Organiza os cursos de liturgia e catequese para adultos e jovens.</p>
                            <div class="mt-3">
                                <a href="#" class="btn btn-sm btn-outline-primary">Contato</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" class="rounded-circle mb-3 team-card" alt="Diácono Paulo">
                            <h5 class="card-title mb-1">Diácono Paulo Roberto</h5>
                            <p class="text-primary mb-3">Instrutor de Bíblia</p>
                            <p class="card-text">Ministra cursos de estudo bíblico e história da Igreja.</p>
                            <div class="mt-3">
                                <a href="#" class="btn btn-sm btn-outline-primary">Contato</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3">Nossos Cursos</h2>
                    <p class="lead text-muted">Programas de formação espiritual para todos os níveis de conhecimento.</p>
                </div>
            </div>
            <div class="row g-4">
                <!-- Course 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-img-top bg-primary text-white text-center py-4">
                            <i class="bi bi-book fs-1"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Estudo Bíblico</h5>
                            <p class="card-text">Curso completo de introdução à Sagrada Escritura.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-calendar-check text-primary me-2"></i> 12 semanas</li>
                                <li><i class="bi bi-people text-primary me-2"></i> 30 vagas</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="#" class="btn btn-primary w-100">Saiba mais</a>
                        </div>
                    </div>
                </div>
                
                <!-- Course 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-img-top bg-primary text-white text-center py-4">
                            <i class="bi bi-chat-square-heart fs-1"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Liturgia</h5>
                            <p class="card-text">Formação para ministros e participantes da liturgia.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-calendar-check text-primary me-2"></i> 8 semanas</li>
                                <li><i class="bi bi-people text-primary me-2"></i> 25 vagas</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="#" class="btn btn-primary w-100">Saiba mais</a>
                        </div>
                    </div>
                </div>
                
                <!-- Course 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-img-top bg-primary text-white text-center py-4">
                            <i class="bi bi-person-heart fs-1"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Doutrina Social</h5>
                            <p class="card-text">Aplicação dos ensinamentos da Igreja na sociedade.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-calendar-check text-primary me-2"></i> 6 semanas</li>
                                <li><i class="bi bi-people text-primary me-2"></i> 20 vagas</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="#" class="btn btn-primary w-100">Saiba mais</a>
                        </div>
                    </div>
                </div>
                
                <!-- Course 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-img-top bg-primary text-white text-center py-4">
                            <i class="bi bi-house-heart fs-1"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Família Cristã</h5>
                            <p class="card-text">Formação para casais e famílias segundo os valores cristãos.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-calendar-check text-primary me-2"></i> 10 semanas</li>
                                <li><i class="bi bi-people text-primary me-2"></i> 15 vagas</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="#" class="btn btn-primary w-100">Saiba mais</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="#" class="btn border-t-cyan-100 btn-lg px-4">
                    Ver Mais
                </a>
            </div>            
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="display-6 fw-bold mb-4">Entre em Contato</h2>
                    <p class="lead text-muted mb-5">Tem dúvidas sobre nossos cursos ou atividades? Fale conosco.</p>
                    
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Endereço</h5>
                        <p>Rua da Fé, 123 - Centro<br>Cidade - Estado</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="bi bi-telephone-fill text-primary me-2"></i> Telefone</h5>
                        <p>(00) 1234-5678<br>(00) 98765-4321</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i> Email</h5>
                        <p>contato@grupointercessao.com.br<br>cursos@grupointercessao.com.br</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="bi bi-clock-fill text-primary me-2"></i> Horário de Atendimento</h5>
                        <p>Segunda a Sexta: 8h às 18h<br>Sábado: 8h às 12h</p>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-4">Envie sua mensagem</h5>
                            <form>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nome</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Assunto</label>
                                    <select class="form-select" id="subject">
                                        <option>Informações sobre cursos</option>
                                        <option>Dúvidas espirituais</option>
                                        <option>Agendamento de encontros</option>
                                        <option>Outros assuntos</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Mensagem</label>
                                    <textarea class="form-control" id="message" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
