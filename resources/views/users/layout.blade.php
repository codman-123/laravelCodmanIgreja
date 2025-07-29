<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <!-- Vite Assets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* ===== ESTILOS PERSONALIZADOS ===== */
        .profile-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #198754;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-left: 10px;
            border: 2px solid white;
        }

        .hero-section {
            background-color: #f8f9fa;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: -80px;
            right: -200px;
            width: 800px;
            height: 600px;
            background: linear-gradient(135deg, rgba(255, 128, 181, 0.3), rgba(144, 137, 252, 0.3));
            transform: rotate(30deg);
            z-index: 0;
            border-radius: 30px;
        }

        /* ===== CAROUSEL STYLES ===== */
        .main-carousel {
            margin-top: 76px; /* Altura da navbar fixa */
            position: relative;
            overflow: hidden;
        }

        .carousel-item {
            height: 500px; /* Altura fixa para consistência */
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .carousel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                45deg,
                rgba(0, 0, 0, 0.4) 0%,
                rgba(0, 0, 0, 0.2) 50%,
                rgba(0, 0, 0, 0.4) 100%
            );
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .carousel-content {
            text-align: center;
            color: white;
            max-width: 600px;
            padding: 0 20px;
        }

        .carousel-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .carousel-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .carousel-btn {
            background-color: #198754;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            color: white;
        }

        .carousel-btn:hover {
            background-color: #157347;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
            color: white;
        }

        .carousel-indicators {
            bottom: 20px;
        }

        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 5px;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid white;
            transition: all 0.3s ease;
        }

        .carousel-indicators .active {
            background-color: #198754;
            transform: scale(1.2);
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 60px;
            height: 60px;
            background-color: rgba(25, 135, 84, 0.8);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: 20px;
        }

        .carousel-control-next {
            right: 20px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background-color: rgba(25, 135, 84, 1);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            width: 24px;
            height: 24px;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .carousel-item {
                height: 400px;
            }

            .carousel-content h2 {
                font-size: 2rem;
            }

            .carousel-content p {
                font-size: 1rem;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 50px;
                height: 50px;
            }

            .carousel-control-prev {
                left: 10px;
            }

            .carousel-control-next {
                right: 10px;
            }
        }

        /* ===== OUTROS ESTILOS ===== */
        .pricing-card {
            transition: transform 0.3s ease;
        }

        .pricing-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background-color: #0d6efd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        footer {
            background-color: #212529;
            padding: 60px 0 20px;
        }

        .footer-link {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-link:hover {
            color: white;
        }

        .social-icon {
            color: #adb5bd;
            font-size: 1.5rem;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .social-icon:hover {
            color: white;
        }

        .navbar-collapse.show {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: rgb(25, 135, 84);
            padding: 1rem;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 999;
        }

        .navbar-collapse.show .nav-link {
            color: white !important;
        }

        .navbar {
            position: relative;
        }

        .circular-img {
            border-radius: 50%;
            object-fit: cover;
            width: 40px;
            height: 40px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/igreja.jpg') }}" alt="Logo" class="circular-img" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('homeUser.home') }}">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homeUser.actividades') }}">Actividades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homeUser.cursos') }}">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homeUser.sobreAcerca') }}">Contactos/Acerca</a>
                    </li>
                </ul>

                @guest
                    <div class="d-flex">
                        <a href="{{ route('auth.login') }}" class="btn btn-outline-success me-2">Entrar</a>
                    </div>
                @endguest

                @auth
                    <div class="d-flex align-items-center">
                        <div class="dropdown me-3">
                            <div class="d-flex align-items-center" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="profile-circle">BS</div>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('homeUser.perfil') }}"><i class="bi bi-person me-2"></i>Perfil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('auth.logout') }}"><i class="bi bi-box-arrow-in-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Carousel Principal -->
    <div id="mainCarousel" class="carousel slide main-carousel" data-bs-ride="carousel" data-bs-interval="5000">
        <!-- Indicadores -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="{{ asset('img/slide1.jpg') }}" class="d-block w-100" alt="Juventude com Propósito">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Bem-vindos à Juventude com Propósito</h2>
                        <p>Transformando vidas através da fé, comunhão e propósito. Junte-se a nós nesta jornada de crescimento espiritual.</p>
                        <a href="{{ route('homeUser.actividades') }}" class="carousel-btn">Conheça Nossas Atividades</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="{{ asset('img/slide2.jpg') }}" class="d-block w-100" alt="Cursos e Formação">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Cursos de Formação Espiritual</h2>
                        <p>Desenvolva sua fé através dos nossos cursos especializados. Aprenda, cresça e compartilhe conhecimento.</p>
                        <a href="{{ route('homeUser.cursos') }}" class="carousel-btn">Ver Cursos Disponíveis</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="{{ asset('img/slide3.jpg') }}" class="d-block w-100" alt="Comunidade Jovem">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Uma Comunidade Unida</h2>
                        <p>Faça parte de uma família que se apoia mutuamente. Encontre amizades verdadeiras e propósito de vida.</p>
                        <a href="{{ route('homeUser.sobreAcerca') }}" class="carousel-btn">Saiba Mais Sobre Nós</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
    </div>

    <!-- Conteúdo Principal -->
    <div class="container-fluid p-4">
        @yield('conteudo')
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-4 text-white">Contactos</h5>
                    <p class="mb-1 text-white">Endereço: Rua da Esperança, 456</p>
                    <p class="mb-1 text-white">Cidade: Sua Cidade</p>
                    <p class="mb-1 text-white">Telefone: +244 987 654 321</p>
                    <p class="text-white">Email: juventude@exemplo.com</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 text-center">
                    <h5 class="mb-4 text-white">Siga-nos</h5>
                    <div class="d-flex justify-content-center">
                        <a href="https://facebook.com" class="social-icon text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="https://instagram.com" class="social-icon text-white me-3"><i class="bi bi-instagram"></i></a>
                        <a href="https://tiktok.com" class="social-icon text-white me-3"><i class="bi bi-tiktok"></i></a>
                        <a href="https://youtube.com" class="social-icon text-white"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end text-center">
                    <h5 class="mb-4 text-white">Atividades Semanais</h5>
                    <p class="mb-1 text-white">Segunda-feira: Grupo de Oração - 19h</p>
                    <p class="mb-1 text-white">Quinta-feira: Curso Temático - 20h</p>
                    <p class="text-white">Sábado: Encontro de Jovens - 17h</p>
                </div>
            </div>
            <hr class="my-4 bg-secondary">
            <div class="text-center">
                <p class="mb-0 text-white">&copy; 2025 Juventude com Propósito. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ativar tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Efeito de rolagem suave para links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Pausar carousel ao passar o mouse
            const carousel = document.getElementById('mainCarousel');
            if (carousel) {
                carousel.addEventListener('mouseenter', function() {
                    bootstrap.Carousel.getInstance(carousel).pause();
                });

                carousel.addEventListener('mouseleave', function() {
                    bootstrap.Carousel.getInstance(carousel).cycle();
                });
            }
        });
    </script>
</body>
</html>
