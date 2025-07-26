<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('perfilCss')

    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
            transition: all 0.3s;
        }

        .sidebar .profile-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .sidebar .nav-link {
            color: #495057;
            border-radius: 0.25rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #198754;
            color: white;
        }

        .main-content {
            background-color: white;
        }

        .header {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }

        .profile-info {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                z-index: 1000;
                margin-left: -250px;
                width: 250px;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main-content {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar bg-white" id="sidebarMenu">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=crop&w=256&q=80"
                            class="rounded-circle profile-img mb-3" alt="Profile Image">
                        <h5 class="mb-1"></h5>
                        <p class="text-muted mb-1"></p>
                        <span class="badge bg-success">Aluno</span>
                    </div>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('homeUser.inicio') }}">
                                <i class="fas fa-home me-2"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('painelUser.etitarPerfil') }}">
                                <i class="fas fa-user-cog me-2"></i>Configurações
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('painelUser.DashUserCursos') }}">
                                <i class="fas fa-book me-2"></i>Cursos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('painelUser.DashUserCertificados') }}">
                                <i class="fas fa-certificate me-2"></i>Certificados
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('painelUser.detalhesActidades') }}">
                                <i class="fas fa-calendar-check me-2"></i>Atividades
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('auth.logout') }}">
                                <i class="fas fa-sign-out-alt me-2"></i>Sair
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Mobile header with hamburger button -->
                <header class="header py-3 mb-4 d-md-none">
                    <div class="container-fluid d-flex justify-content-between align-items-center">
                        <button class="btn" type="button" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="h4 mb-0 text-success">@yield('title')</h1>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="#">Sair</a></li>
                            </ul>
                        </div>
                    </div>
                </header>

                @yield('perfil')
            </main>
        </div>
    </div>

    <!-- Sidebar toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebarMenu');
            const sidebarToggle = document.getElementById('sidebarToggle');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }

            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        sidebar.classList.remove('show');
                    }
                });
            });
        });
    </script>

    @stack('confperfiljs')
</body>

</html>
