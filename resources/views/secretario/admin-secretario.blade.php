<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Painel do Secretário - Igreja')</title>

    <!-- Vite Assets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Estilo adicional para a imagem circular */
        .sidebar-logo {
            border-radius: 50%;
            border: 3px solid #fff;
            object-fit: cover;
            width: 100px;
            height: 100px;
        }

        /* Ajustes para o menu lateral */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        #sidebar {
            width: 250px;
            background: #198754;
            color: #fff;
            transition: all 0.3s ease;
            height: 100vh;
            position: fixed;
            z-index: 1000;
            left: 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            transform: translateX(0);
        }

        #sidebar.hidden {
            transform: translateX(-100%);
        }

        #content {
            width: 100%;
            min-height: 100vh;
            transition: all 0.3s ease;
            position: relative;
        }

        @media (min-width: 769px) {
            #sidebar.hidden + #content {
                width: 100%;
                margin-left: 0;
            }
        }

        /* Botão que acompanha a sidebar */
        #sidebarCollapse {
            position: fixed;
            left: 260px;
            top: 10px;
            z-index: 1100;
            transition: all 0.3s ease;
            background: #198754;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        #sidebar.hidden + #content #sidebarCollapse {
            left: 10px;
        }

        @media (max-width: 768px) {
            #sidebar:not(.hidden) {
                transform: translateX(0);
            }

            #sidebar.hidden {
                transform: translateX(-100%);
            }

            #sidebarCollapse {
                left: 10px;
            }

            #sidebar:not(.hidden) + #content #sidebarCollapse {
                left: 260px;
            }
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s;
            height: 100%;
            min-height: 150px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .navbar {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            padding-left: 60px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 20px;
            height: 100%;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0,0,0,.125);
            border-radius: 10px 10px 0 0 !important;
        }

        .container-fluid {
            padding: 20px;
            width: 100%;
        }

        canvas {
            width: 100% !important;
            height: 300px !important;
        }

        .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .sidebar-logo {
            border-radius: 50%;
            border: 3px solid white;
        }

        .list-unstyled.components {
            padding: 20px 0;
            margin: 0;
        }

        .list-unstyled.components li {
            padding: 10px 20px;
            transition: all 0.3s;
            list-style: none;
        }

        .list-unstyled.components li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .list-unstyled.components li:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .list-unstyled.components li.active {
            background: rgba(0, 0, 0, 0.2);
        }

        .list-unstyled.components li i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="active">
            <div class="sidebar-header text-center">
                <img src="{{ asset('img/igreja.jpg') }}" alt="Logo Igreja" class="sidebar-logo">
                <h6 class="mt-2 text-white">Secretário</h6>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.menu.secretario')}}"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
                </li>
                <li>
                    <a href="#cultoSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                        <i class="fas fa-church"></i> <span>Acadêmico</span>
                    </a>
                    <ul class="collapse list-unstyled" id="cultoSubmenu">
                            <li>
                                <a href="{{ route('admin.menu.curso.index')}}"><i class="fas fa-book"></i> Cursos</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.menu.turma.index')}}"><i class="fas fa-users"></i>Turmas</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.menu.matricula.index')}}"><i class="fas fa-clipboard-list"></i>Matrículas</a>
                            </li>
                            <li>
                                    <a href="{{ route('admin.menu.modulo.index') }}"><i
                                            class="fas fa-user-graduate"></i> Módulos</a>
                                </li>
                                 <li>
                                    <a href="{{ route('admin.menu.departamento.index') }}"><i
                                            class="fas fa-user-graduate"></i> Departamentos</a>
                                </li>
                                 <li>
                                    <a href="{{ route('admin.menu.grupo.index') }}"><i
                                            class="fas fa-user-graduate"></i>Grupos</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.menu.alunos.documentos.index') }}"><i
                                            class="fas fa-user-graduate"></i>Documentos dos Alunos</a>
                                </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('admin.menu.avaliacao.index')}}">
                        <i class="fas fa-clipboard-check"></i> <span>Avaliações</span>
                    </a>
                </li>

                    <li>
                        <a href="{{ route('admin.menu.actividade.index')}}">
                            <i class="fas fa-clipboard"></i> <span>Atividades</span>
                        </a>
                    </li>

                <li>
                    <a href="{{ route('admin.relatorios.indexSecretario') }}">
                        <i class="fas fa-file-alt"></i> <span>Relatórios</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.menu.frequencia.index')}}">
                        <i class="fas fa-clipboard"></i> <span>Frequência</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.menu.sede.show',[auth()->user()->id])}}">
                        <i class="fas fa-map-pin"></i> <span>Sede</span>
                    </a>
                </li>
                <li>
                        <a href="{{ route('admin.menu.usuario.professores') }}">
                            <i class="fas fa-chalkboard-teacher"></i> <span>Formadores</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.usuario.alunos') }}">
                            <i class="fas fa-child"></i> <span>Alunos</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('aluno/avaliacoes*') ? 'active' : '' }}">
                    <a href="{{ route('membro.solicitacoes',['enviadas'])}}">
                        <i class="fas fa-clipboard-check"></i> <span>Solicitações</span>
                    </a>
                </li>
                     <li>
                        <a href="{{ route('admin.menu.usuario.alunos-nao-matriculados') }}">
                            <i class="fas fa-chalkboard-teacher"></i><span>Alunos Não Matriculados</span>
                        </a>
                    </li>
                    
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-success">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="messageDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-envelope fa-lg"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    5
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messageDropdown">
                                <li><h6 class="dropdown-header">Mensagens</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <img src="member1.jpg" alt="Membro" class="rounded-circle me-2" width="40">
                                        <div>
                                            <p class="mb-0 fw-bold">Maria Silva</p>
                                            <p class="mb-0 small text-muted">Preciso de ajuda com...</p>
                                            <p class="mb-0 small text-muted">Há 5 minutos</p>
                                        </div>
                                    </div>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as mensagens</a></li>
                            </ul>
                        </div>

                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="notificationDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    3
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                <li><h6 class="dropdown-header">Notificações</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="bg-success text-white rounded-circle p-2 me-2">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0">Novo evento adicionado</p>
                                            <p class="mb-0 small text-muted">Há 10 minutos</p>
                                        </div>
                                    </div>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as notificações</a></li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="user-default.png" alt="Admin" class="rounded-circle me-2" width="40">
                                <span>{{ auth()->user()->name." ".auth()->user()->sobrenome}}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="{{ route('auth.show.page.editar.perfil',[auth()->user()->id])}}"><i class="fas fa-user me-2"></i> Meu Perfil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('auth.logout')}}"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Additional Scripts -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const sidebarCollapse = document.getElementById('sidebarCollapse');

            // Verifica o estado inicial
            let isSidebarOpen = localStorage.getItem('sidebarState') !== 'closed';

            // Aplica o estado inicial
            if (!isSidebarOpen) {
                sidebar.classList.add('hidden');
            }

            // Função para alternar a sidebar
            function toggleSidebar() {
                isSidebarOpen = !isSidebarOpen;

                sidebar.classList.toggle('hidden');

                // Salva o estado no localStorage
                localStorage.setItem('sidebarState', isSidebarOpen ? 'open' : 'closed');

                // Ajusta a posição do botão
                adjustButtonPosition();
            }

            // Ajusta a posição do botão
            function adjustButtonPosition() {
                if (window.innerWidth > 768) {
                    sidebarCollapse.style.left = sidebar.classList.contains('hidden') ? '10px' : '260px';
                } else {
                    sidebarCollapse.style.left = sidebar.classList.contains('hidden') ? '10px' : '260px';
                }
            }

            // Evento de clique no botão
            sidebarCollapse.addEventListener('click', toggleSidebar);

            // Comportamento responsivo
            function checkResponsive() {
                if (window.innerWidth <= 768) {
                    // Mobile - fecha a sidebar por padrão
                    if (isSidebarOpen) {
                        toggleSidebar();
                    }
                } else {
                    // Desktop - abre a sidebar por padrão
                    if (!isSidebarOpen) {
                        toggleSidebar();
                    }
                }
            }

            // Verifica na carga inicial
            if (window.innerWidth <= 768) {
                checkResponsive();
            } else {
                adjustButtonPosition();
            }

            // Verifica no redimensionamento
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768) {
                    if (isSidebarOpen) {
                        sidebar.classList.add('hidden');
                        isSidebarOpen = false;
                        localStorage.setItem('sidebarState', 'closed');
                    }
                } else {
                    if (!isSidebarOpen) {
                        sidebar.classList.remove('hidden');
                        isSidebarOpen = true;
                        localStorage.setItem('sidebarState', 'open');
                    }
                }
                adjustButtonPosition();
            });
        });
    </script>

    @stack('dashboard-scripts')
</body>
</html>
