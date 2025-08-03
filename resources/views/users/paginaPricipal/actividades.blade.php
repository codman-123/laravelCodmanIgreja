@extends('users.layout')

@section('title', 'Actividades')

@section('conteudo')
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4 text-dark">Junte-se à Nossa Juventude em Cristo</h1>
                    <p class="lead mb-3 text-dark-50">
                        Descubra as atividades que fortalecem a fé, criam laços e transformam vidas. Seja participando da missa, de um grupo de jovens ou de ações sociais, há sempre algo especial para você viver em comunidade e crescer espiritualmente.
                    </p>
                    <p class="lead mb-5 text-dark">"Mas os que esperam no Senhor renovarão as suas forças; subirão com asas como águias; correrão e não se cansarão; caminharão e não se fatigarão." (Isaías 40:31)</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid py-5">
        <div class="row">
            <main class="col-md-9 mx-auto col-lg-10 px-md-4">
                <div class="row">
                    <div class="col-12 mb-5">
                        <h2 class="display-5 fw-bold mb-4 text-center text-primary">Nossas Atividades</h2>

                        <!-- Carrossel principal para todas as atividades -->
                        <div class="swiper-container myActivitiesSwiper position-relative py-3">
                            <div class="swiper-wrapper">
                                @foreach ($actividades as $at)
                                    <div class="swiper-slide">
                                        <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                            <div class="card-img-top bg-primary text-white text-center py-4 position-relative">
                                                <i class="bi bi-book fs-1"></i>
                                                <div class="position-absolute top-0 end-0 bg-white text-primary px-2 py-1 small fw-bold rounded-bl">
                                                    {{ $at->status }}
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <h5 class="card-title fw-bold text-primary">{{ $at->nome }}</h5>
                                                <p class="card-text text-muted">{{ Str::limit($at->descricao, 60) }}</p>
                                                <ul class="list-unstyled mt-3">
                                                    <li class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i> {{ $at->local }}</li>
                                                    <li><i class="bi bi-calendar-week text-primary me-2"></i> Domingos 9:00h</li>
                                                </ul>
                                            </div>
                                            <div class="card-footer bg-transparent border-0 pt-0">
                                                <a href="{{ route('homeUser.detalhesactivides',$at->id) }}" class="btn btn-primary w-100 rounded-pill py-2">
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
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection