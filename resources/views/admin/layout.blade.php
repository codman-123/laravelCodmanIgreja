<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel Administrativo - Igreja Graça')</title>

    <!-- Vite Assets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('dataTable/dataTables.bootstrap5.min.css') }}">
    @stack('styles')

    <!-- CSS INLINE PARA SIDEBAR -->
    <style>
        /* Estilos base para desktop (NÃO MEXER AQUI) */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #fff;
            color: #333;
            transition: all 0.3s;
            border-right: 1px solid #dee2e6;
        }

        /* Desktop - sidebar colapsada (NÃO MEXER AQUI) */
        #sidebar.collapsed {
            margin-left: -250px;
        }

        #content {
            width: 100%;
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Sidebar header */
        .sidebar-header {
            padding: 20px;
            background: #198754;
            color: white;
            text-align: center;
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .sidebar-header .logo-small {
            display: none;
        }

        /* Menu styling */
        #sidebar ul.components {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        #sidebar ul.components li {
            border-bottom: 1px solid #f8f9fa;
        }

        #sidebar ul.components li a {
            padding: 15px 20px;
            font-size: 14px;
            display: block;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
        }

        #sidebar ul.components li a:hover {
            background: #f8f9fa;
            color: #198754;
        }

        #sidebar ul.components li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Submenu styling */
        #sidebar ul.components ul {
            background: #f8f9fa;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #sidebar ul.components ul li a {
            padding: 12px 20px 12px 50px;
            font-size: 13px;
            background: #f8f9fa;
        }

        #sidebar ul.components ul li a:hover {
            background: #e9ecef;
        }

        /* Dropdown toggle styling */
        .dropdown-toggle::after {
            float: right;
            margin-top: 8px;
        }

        /* Mobile styles */
        @media (max-width: 816px) {
            .wrapper {
                flex-direction: column;
            }

            #sidebar {
                position: fixed !important; /* Garante que fique fixo */
                top: 0;
                left: -250px !important; /* Escondido por padrão em mobile */
                height: 100vh;
                z-index: 1050;
                box-shadow: 3px 0 10px rgba(0,0,0,0.1);
                overflow-y: auto;
            }

            #sidebar.mobile-open {
                left: 0 !important; /* Mostra quando mobile-open */
            }

            .mobile-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
                display: none;
            }

            .mobile-overlay.show {
                display: block;
            }

            #content {
                width: 100%;
                margin-left: 0;
            }

            .navbar {
                padding: 0.5rem 1rem;
            }

            .container-fluid.p-4 {
                padding: 1rem !important;
            }

            /* Mobile menu adjustments */
            .sidebar-header h3 {
                font-size: 1.2rem;
            }

            #sidebar ul.components li a {
                padding: 15px 20px;
                font-size: 14px;
            }

            #sidebar ul.components ul li a {
                padding: 12px 20px 12px 50px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            #sidebar {
                width: 280px !important;
                left: -280px !important;
            }

            #sidebar.mobile-open {
                left: 0 !important;
            }

            .navbar .ms-auto span {
                display: none;
            }

            .navbar .ms-auto img {
                width: 32px;
                height: 32px;
            }

            .container-fluid.p-4 {
                padding: 0.5rem !important;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <div class="text-center mb-3">
                    <img src="{{ asset('img/igreja.jpg') }}" alt="Igreja Graça" class="rounded-circle border border-3 border-success" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
                <div class="logo-small">IG</div>
            </div>
            <ul class="list-unstyled components">
                <li>
                    <a href="{{ route('admin.menu.usuario.index') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-users"></i> Utilizador
                    </a>
                </li>
                <li>
                    <a href="#cultoSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                        <i class="fas fa-church"></i> <span>Acadêmico</span>
                    </a>
                    <ul class="collapse list-unstyled" id="cultoSubmenu">
                        <li>
                            <a href="{{ route('admin.menu.curso.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-book"></i> Cursos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.turma.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-users"></i> Turmas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.matricula.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-user-graduate"></i> Matrículas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.modulo.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-user-graduate"></i> Módulos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.departamento.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-user-graduate"></i> Departamentos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.grupo.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-user-graduate"></i> Grupos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.alunos.documentos.index') }}" onclick="closeMobileSidebar()">
                                <i class="fas fa-user-graduate"></i> Documentos dos Alunos
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('admin.menu.avaliacao.index') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-clipboard-check"></i> <span>Avaliações</span>
                    </a>
                </li>
                @cannot('professor', auth()->user())
                <li>
                    <a href="{{ route('admin.menu.actividade.index') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-clipboard"></i> <span>Atividades</span>
                    </a>
                </li>
                @endcannot
                <li>
                    <a href="{{ route('admin.menu.submodulo.index') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-users"></i> Submodulo
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.frequencia.index') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-clipboard"></i> <span>Frequência</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.usuario.professores') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-chalkboard-teacher"></i> <span>Formadores</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.usuario.alunos') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-child"></i> <span>Alunos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.usuario.alunos-nao-matriculados') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-chalkboard-teacher"></i> <span>Alunos Não Matriculados</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.usuario.secretarios') }}" onclick="closeMobileSidebar()">
                        <i class="fas fa-chalkboard-teacher"></i> <span>Secretários</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <!-- BOTÃO HAMBURGER -->
                    <button type="button" id="sidebarCollapse" class="btn btn-success" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="messageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-envelope fa-lg"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">5</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messageDropdown">
                                <li><h6 class="dropdown-header">Mensagens</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <img src="{{ asset('images/member1.jpg') }}" alt="Membro" class="rounded-circle me-2" width="40">
                                        <div>
                                            <p class="mb-0 fw-bold">Maria Silva</p>
                                            <p class="mb-0 small text-muted">Preciso de ajuda com...</p>
                                            <p class="mb-0 small text-muted">Há 5 minutos</p>
                                        </div>
                                    </div>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <img src="{{ asset('images/member2.jpg') }}" alt="Membro" class="rounded-circle me-2" width="40">
                                        <div>
                                            <p class="mb-0 fw-bold">José Santos</p>
                                            <p class="mb-0 small text-muted">Sobre o evento de...</p>
                                            <p class="mb-0 small text-muted">Há 30 minutos</p>
                                        </div>
                                    </div>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as mensagens</a></li>
                            </ul>
                        </div>
                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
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
                                <li><a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="bg-primary text-white rounded-circle p-2 me-2">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0">5 novos membros registrados</p>
                                            <p class="mb-0 small text-muted">Há 3 horas</p>
                                        </div>
                                    </div>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as notificações</a></li>
                            </ul>
                        </div>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ auth()->check() && auth()->user()->foto_perfil ? asset(auth()->user()->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->check() ? (auth()->user()->name . ' ' . auth()->user()->sobrenome) : 'Visitante') . '&background=198754&color=fff' }}" alt="Perfil" class="rounded-circle me-2" width="40">
                                <span>@if(auth()->check()){{ auth()->user()->name }} {{ auth()->user()->sobrenome }}@endif</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Meu Perfil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('auth.logout') }}"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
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

    <!-- Overlay para mobile -->
    <div class="mobile-overlay" onclick="closeMobileSidebar()"></div>

    <!-- Scripts -->
    @stack('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('dataTable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dataTable/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('swalert/sweetalert2@11.js') }}"></script>

    <!-- JAVASCRIPT FUNCIONAL -->
    <script>
        // Função para verificar se é mobile
        function isMobile() {
            return window.innerWidth <= 816;
        }

        // Função principal para toggle da sidebar
        function toggleSidebar() {
            console.log('🔥 Toggle chamado! Mobile:', isMobile());

            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.mobile-overlay');

            if (isMobile()) {
                // MOBILE - usar classes mobile
                if (sidebar.classList.contains('mobile-open')) {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                    console.log('📱 Sidebar FECHADA em mobile');
                } else {
                    sidebar.classList.add('mobile-open');
                    overlay.classList.add('show');
                    document.body.style.overflow = 'hidden';
                    console.log('📱 Sidebar ABERTA em mobile');
                }
            } else {
                // DESKTOP - usar classe collapsed (NÃO MEXER AQUI)
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    console.log('💻 Sidebar MOSTRADA em desktop');
                } else {
                    sidebar.classList.add('collapsed');
                    console.log('💻 Sidebar ESCONDIDA em desktop');
                }
            }
        }

        // Fechar sidebar em mobile
        function closeMobileSidebar() {
            if (isMobile()) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.querySelector('.mobile-overlay');

                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                console.log('📱 Sidebar fechada');
            }
        }

        // Inicialização
        window.addEventListener('load', function() {
            console.log('🚀 Página carregada!');

            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.mobile-overlay');

            if (isMobile()) {
                // Mobile: sidebar escondida, sem classes desktop
                sidebar.classList.remove('mobile-open', 'collapsed'); // Remove 'collapsed' também
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                console.log('📱 Inicializado para mobile');
            } else {
                // Desktop: sidebar visível por padrão (remove mobile-open)
                sidebar.classList.remove('mobile-open');
                // Se a sidebar não tem a classe 'collapsed', ela estará visível por padrão
                // Se ela já tem 'active' do Laravel, ela permanece 'active'
                console.log('💻 Inicializado para desktop - sidebar visível');
            }
        });

        // Ajustar ao redimensionar
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.mobile-overlay');

            if (!isMobile()) {
                // Desktop: limpar classes mobile
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                // Garante que a sidebar esteja visível no desktop se não estiver colapsada
                if (!sidebar.classList.contains('collapsed')) {
                    // Adiciona 'active' se não estiver presente e não estiver colapsada
                    // Isso é para o caso de ter sido 'active' antes de ir para mobile
                    sidebar.classList.add('active');
                }
                console.log('💻 Redimensionado para desktop');
            } else {
                // Mobile: limpar classes desktop e esconder sidebar
                sidebar.classList.remove('collapsed', 'mobile-open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                console.log('📱 Redimensionado para mobile');
            }
        });

        // jQuery ready para outros scripts
        $(document).ready(function() {
            console.log('📚 jQuery carregado');

            // DataTables
            if ($('#myTable').length) {
                $('#myTable').DataTable();
            }
            $('table').attr('id', 'myTable');

            // Select2
            $('.select2').select2({
                width: '100%',
                placeholder: 'Selecione',
                language: 'pt-BR'
            });

            // SweetAlert2
            @if (session('success_alert'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: '{{ session('success_alert') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                });
            @endif

            @if (session('error_alert'))
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: '{{ session('error_alert') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            @if ($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    html: `
                        <ul class="text-left">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ffc107'
                });
            @endif
        });

        // SweetAlert2 para sessões
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                text: @json(session('success')),
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                text: @json(session('error')),
                timer: 3500,
                showConfirmButton: false
            });
        @endif
    </script>
</body>
</html>
