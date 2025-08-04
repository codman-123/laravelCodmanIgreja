    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <div id="mainCarousel" class="carousel slide main-carousel" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/Untitled.jpeg') }}" class="d-block w-100" alt="Juventude com Propósito">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Bem-vindos à Juventude com Propósito</h2>
                        <p>Transformando vidas através da fé, comunhão e propósito. Junte-se a nós nesta jornada de crescimento espiritual.</p>
                        <a href="{{ route('homeUser.actividades') }}" class="carousel-btn">Conheça Nossas Atividades</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/Untitled3.jpeg') }}" class="d-block w-100" alt="Cursos e Formação">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Cursos de Formação Espiritual</h2>
                        <p>Desenvolva sua fé através dos nossos cursos especializados. Aprenda, cresça e compartilhe conhecimento.</p>
                        <a href="{{ route('homeUser.cursos') }}" class="carousel-btn">Ver Cursos Disponíveis</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/Untitled2.jpeg') }}" class="d-block w-100" alt="Comunidade Jovem">
                <div class="carousel-overlay">
                    <div class="carousel-content">
                        <h2>Uma Comunidade Unida</h2>
                        <p>Faça parte de uma família que se apoia mutuamente. Encontre amizades verdadeiras e propósito de vida.</p>
                        <a href="{{ route('homeUser.sobreAcerca') }}" class="carousel-btn">Saiba Mais Sobre Nós</a>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
    </div>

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

    <style>

        /* ===== CAROUSEL STYLES ===== */
        .main-carousel {
            width: 100%;
            max-width: 100vw; /* Garante que não ultrapasse a viewport */
            position: relative;
            overflow: hidden;
            margin: 0;
            padding: 0;
            box-sizing: border-box; /* Inclui padding na largura total */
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


    </style>
