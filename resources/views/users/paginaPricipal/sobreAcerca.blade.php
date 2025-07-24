@extends('users.layout')

@section('title', 'Contactos')

@section('conteudo')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="alert alert-primary d-inline-block rounded-pill px-4">
                        <i class="bi bi-megaphone-fill me-2"></i> Novos cursos disponíveis! 
                        <a href="#" class="alert-link fw-bold">Saiba mais <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <h1 class="display-4 fw-bold mb-4 text-dark">Crescimento espiritual através do conhecimento</h1>
                    <p class="lead mb-5 text-dark-50">Oferecemos cursos e formações para fortalecer sua fé e compreensão dos ensinamentos sagrados.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3 text-primary">Conheça nossa liderança espiritual</h2>
                <p class="lead text-muted">Nossa equipe é composta por dedicados líderes religiosos e educadores comprometidos com seu crescimento espiritual.</p>
            </div>
        </div>

        <div class="swiper myTeamSwiper position-relative py-3">
            <div class="swiper-wrapper pb-4">
                @foreach($users as $user)
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden">
                            <div class="card-body text-center p-4">
                                <!-- Foto do usuário (substitua pelo campo correto do seu modelo) -->
                                 @if($user->foto_perfil && file_exists(public_path('storage/' . $user->foto_perfil)))
                                    <img src="{{ asset('storage/' . $user->foto_perfil) }}"
                                        class="rounded-circle mb-3 img-thumbnail border-primary"
                                        alt="{{ $user->name }}"
                                        width="120" height="120">
                                @else
                                    <img src="{{ asset('img/placeholder.jpg') }}"
                                        class="rounded-circle mb-3 img-thumbnail border-secondary"
                                        alt="Imagem padrão"
                                        width="120" height="120">
                                @endif

                                <h5 class="card-title fw-bold mb-1">{{ $user->name }} {{$user->sobrenome}}</h5>
                               
                                
                                <!-- Cargo baseado no nível de acesso -->
                                <p class="text-primary mb-3">
                                    @if($user->nivel_acesso_id == 1)
                                        {{ $user->nivel_acesso->nome ?? 'Nível desconhecido' }}

                                    @elseif($user->nivel_acesso_id == 2)
                                        {{ $user->nivel_acesso->nome ?? 'Nível desconhecido' }}

                                    @else
                                        Líder Religioso
                                    @endif
                                </p>
                                
                                <p  class="ard-text text-muted">Genero:{{ $user->genero}}</p >
                                <p  class="ard-text text-muted">Email:{{ $user->email}}</p >
                                <!-- Descrição (substitua pelo campo correto ou use um campo padrão) -->
                                <p class="card-text text-muted">
                                    Província: {{ $user->municipio->provincia->nome ?? 'Sem província' }} || 
                                    Sede: {{ $user->sede->nome ?? 'Sem sede' }}

                                </p>
                                
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Navegação -->
            <div class="swiper-button-next bg-white text-primary rounded-circle shadow-sm"></div>
            <div class="swiper-button-prev bg-white text-primary rounded-circle shadow-sm"></div>
            <!-- Paginação -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

    <!-- Courses Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-3 text-primary">Nossos Cursos</h2>
                    <p class="lead text-muted">Programas de formação espiritual para todos os níveis de conhecimento.</p>
                </div>
            </div>

            <!-- Seção estática para os 3 primeiros cursos -->
            <div class="row mb-5 g-4">
                @foreach ($cursos->take(3) as $cs)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $cs->capa) }}" class="card-img-top" alt="{{ $cs->nome }}" style="object-fit: cover; height: 200px;">
                                <div class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 small fw-bold rounded-bl">
                                    {{ $cs->status }}
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-primary">{{ $cs->nome }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($cs->descricao, 60) }}</p>
                                <ul class="list-unstyled mt-3">
                                    <li class="mb-2"><i class="bi bi-clock-fill text-primary me-2"></i> {{ $cs->duracao }}</li>
                                    <li><i class="bi bi-calendar-week text-primary me-2"></i> Início: {{ $cs->data_inicio }}</li>
                                </ul>
                            </div>
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <a href="#" class="btn btn-primary w-100 rounded-pill py-2">
                                    Saiba mais <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Carrossel para cursos adicionais (se houver mais de 3) -->
            @if ($cursos->count() > 3)
                <div class="swiper myCoursesSwiper position-relative py-3">
                    <div class="swiper-wrapper pb-4">
                        @foreach ($cursos->skip(3) as $cs)
                            <div class="swiper-slide">
                                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/' . $cs->capa) }}" class="card-img-top" alt="{{ $cs->nome }}" style="object-fit: cover; height: 200px;">
                                        <div class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 small fw-bold rounded-bl">
                                            {{ $cs->status }}
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-primary">{{ $cs->nome }}</h5>
                                        <p class="card-text text-muted">{{ Str::limit($cs->descricao, 60) }}</p>
                                        <ul class="list-unstyled mt-3">
                                            <li class="mb-2"><i class="bi bi-clock-fill text-primary me-2"></i> {{ $cs->duracao }}</li>
                                        </ul>
                                    </div>
                                    <div class="card-footer bg-transparent border-0 pt-0">
                                        <a href="#" class="btn btn-primary w-100 rounded-pill py-2">
                                            Saiba mais <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Navegação -->
                    <div class="swiper-button-next bg-white text-primary rounded-circle shadow-sm"></div>
                    <div class="swiper-button-prev bg-white text-primary rounded-circle shadow-sm"></div>
                    <!-- Paginação -->
                    <div class="swiper-pagination"></div>
                </div>
            @endif
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4 text-primary">Entre em Contato</h2>
                    <p class="lead text-muted mb-5">Tem dúvidas sobre nossos cursos ou atividades? Fale conosco.</p>

                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 text-primary fs-4">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-2">Endereço</h5>
                            <p class="text-muted mb-0">Rua da Fé, 123 - Centro<br>Cidade - Estado</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 text-primary fs-4">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-2">Telefone</h5>
                            <p class="text-muted mb-0">(00) 1234-5678<br>(00) 98765-4321</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 text-primary fs-4">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-2">Email</h5>
                            <p class="text-muted mb-0">contato@grupointercessao.com.br<br>cursos@grupointercessao.com.br</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="flex-shrink-0 text-primary fs-4">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-2">Horário de Atendimento</h5>
                            <p class="text-muted mb-0">Segunda a Sexta: 8h às 18h<br>Sábado: 8h às 12h</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-lg-5">
                            <h5 class="card-title mb-4 text-primary">Envie sua mensagem</h5>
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
                                <div class="mb-4">
                                    <label for="message" class="form-label">Mensagem</label>
                                    <textarea class="form-control" id="message" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                                    <i class="bi bi-send-fill me-2"></i> Enviar Mensagem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection