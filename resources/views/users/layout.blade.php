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
        /* Estilos personalizados */
        .profile-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #198754;
            /* Verde Bootstrap */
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

        /* Fundo para o menu aberto no mobile */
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://tailwindui.com/plus/img/logos/mark.svg?color=indigo&shade=600" alt="Logo"
                    height="32">
                <span class="ms-2 fw-bold text-success">Igreja Graça</span>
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
                            <div class="d-flex align-items-center" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <div class="profile-circle">BS</div>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('homeUser.perfil') }}"><i
                                            class="bi bi-person me-2"></i>Perfil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('auth.logout') }}"><i
                                            class="bi bi-box-arrow-in-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>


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
                        <a href="https://facebook.com" class="social-icon text-white me-3"><i
                                class="bi bi-facebook"></i></a>
                        <a href="https://instagram.com" class="social-icon text-white me-3"><i
                                class="bi bi-instagram"></i></a>
                        <a href="https://tiktok.com" class="social-icon text-white me-3"><i
                                class="bi bi-tiktok"></i></a>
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
        // JavaScript para funcionalidades adicionais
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
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>

</body>

</html>
