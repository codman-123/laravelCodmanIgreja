@extends('users.layout')

@section('title', 'Cursos Disponíveis')
@section('conteudo')
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4 text-dark">Conheça Nossos Cursos</h1>
                    <p class="lead mb-3 text-dark-50">
                        Amplie seu conhecimento com nossos cursos voltados para a formação cristã e desenvolvimento pessoal. Participe, cresça e compartilhe.
                    </p>
                </div>
            </div>
        </div>
    </section>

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
                                @if($cs->capa && file_exists(public_path('storage/' . $cs->capa)))
                                    <img src="{{ asset('storage/' . $cs->capa) }}" class="card-img-top" alt="{{ $cs->nome }}" style="object-fit: cover; height: 200px;">
                                @else
                                    <img src="{{ asset('img/placeholder.jpg') }}" class="card-img-top" alt="Imagem padrão" style="object-fit: cover; height: 200px;">
                                @endif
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
                                <a href="{{ route('homeUser.detalhesCursos',$cs->id) }}" class="btn btn-primary w-100 rounded-pill py-2">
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
                    <!-- Navegação -->
                    <div class="swiper-button-next bg-white text-primary rounded-circle shadow-sm"></div>
                    <div class="swiper-button-prev bg-white text-primary rounded-circle shadow-sm"></div>
                    <!-- Paginação -->
                    <div class="swiper-pagination"></div>
                </div>
            @endif
        </div>
    </section>
@endsection