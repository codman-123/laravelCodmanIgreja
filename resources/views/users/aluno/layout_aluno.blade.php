<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Painel do Aluno - Igreja')</title>

    <!-- Vite Assets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet" />

    @stack('styles')
    <style>
        /* Círculo de iniciais do usuário */
        .profile-circle {
            width: 48px;
            height: 48px;
            background: #43b97f;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            font-weight: bold;
            margin-right: 10px;
            box-shadow: 0 2px 8px rgba(67, 185, 127, 0.08);
        }

        /* Notificações dropdown */
        .notification-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid #f0f0f0;
            background: #fff;
        }

        .notification-icon {
            background: #43b97f;
            color: #fff;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-right: 14px;
        }

        .notification-title {
            font-weight: bold;
            color: #222;
            margin-bottom: 2px;
        }

        .notification-time {
            color: #888;
            font-size: 0.95em;
        }

        .dropdown-header-custom {
            background: #7be3a6;
            color: #fff;
            border-radius: 6px 6px 0 0;
            padding: 10px 16px;
            font-weight: bold;
            font-size: 1.1em;
        }

        .dropdown-footer-custom {
            background: #7be3a6;
            color: #fff;
            border-radius: 0 0 6px 6px;
            text-align: center;
            font-weight: bold;
            padding: 10px 0;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dropdown-footer-custom:hover {
            background: #43b97f;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="active">
            <div class="sidebar-header">
                <h3>Igreja Graça</h3>
                <div class="logo-small">PA</div>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ request()->is('aluno/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('aluno.dashboard') }}"><i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span></a>
                </li>

                <li class="{{ request()->is('aluno/actividades*') ? 'active' : '' }}">
                    <a href="{{ route('aluno.actividades') }}">
                        <i class="fas fa-calendar"></i> <span>Atividades</span>
                    </a>
                </li>

                <li class="{{ request()->is('aluno/frequencias*') ? 'active' : '' }}">
                    <a href="{{ route('aluno.frequencias') }}">
                        <i class="fas fa-clipboard"></i> <span>Frequências</span>
                    </a>
                </li>

                <li class="{{ request()->is('aluno/avaliacoes*') ? 'active' : '' }}">
                    <a href="{{ route('aluno.avaliacoes') }}">
                        <i class="fas fa-clipboard-check"></i> <span>Avaliações</span>
                    </a>
                </li>

                <li class="{{ request()->is('aluno/disciplinas*') ? 'active' : '' }}">
                    <a href="{{ route('aluno.disciplinas') }}">
                        <i class="fas fa-book"></i> <span>Disciplinas</span>
                    </a>
                </li>

                <li class="{{ request()->is('aluno/perfil*') ? 'active' : '' }}">
                    <a href="{{ route('aluno.perfil') }}">
                        <i class="fas fa-user"></i> <span>Perfil</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-success">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="messageDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    id="notification-count">
                                    0
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messageDropdown"
                                style="width: 350px;">
                                <li class="dropdown-header-custom">Notificações</li>
                                <div id="notifications-list"></div>
                                <li>
                                    <a class="dropdown-footer-custom" href="{{ route('notificacoes.index') }}">
                                        Ver todas as notificações
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <div class="d-flex align-items-center" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <div class="profile-circle me-2">
                                    {{ substr(auth()->user()->name, 0, 1) }}{{ substr(auth()->user()->sobrenome, 0, 1) }}
                                </div>
                                <span class="text-dark">{{ auth()->user()->name }}
                                    {{ auth()->user()->sobrenome }}</span>
                                <i class="fas fa-chevron-down ms-2"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('aluno.perfil') }}"><i
                                            class="fas fa-user me-2"></i>Meu Perfil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('auth.logout') }}"><i
                                            class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Toggle sidebar
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Selecione',
                language: 'pt-BR'
            });

            // SweetAlert2 para mensagens de sucesso
            @if (session('success_alert'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: '{{ session('success_alert') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                });
            @endif

            // SweetAlert2 para mensagens de erro
            @if (session('error_alert'))
                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: '{{ session('error_alert') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            // SweetAlert2 para erros de validação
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

        document.addEventListener('DOMContentLoaded', function() {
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

            // Sistema de Notificações
            carregarNotificacoes();

            // Atualizar notificações a cada 30 segundos
            setInterval(carregarNotificacoes, 30000);
        });

        // Função para carregar notificações
        function carregarNotificacoes() {
            fetch('{{ route('notificacoes.get') }}')
                .then(response => response.json())
                .then(data => {
                    atualizarContadorNotificacoes(data.count);
                    atualizarListaNotificacoes(data.notificacoes);
                })
                .catch(error => console.error('Erro ao carregar notificações:', error));
        }

        // Função para atualizar o contador de notificações
        function atualizarContadorNotificacoes(count) {
            const badge = document.getElementById('notification-count');
            badge.textContent = count;

            if (count > 0) {
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        }

        // Função para atualizar a lista de notificações
        function atualizarListaNotificacoes(notificacoes) {
            const container = document.getElementById('notifications-list');

            if (notificacoes.length === 0) {
                container.innerHTML = `
                    <li class="px-3 py-2">
                        <small class="text-muted">Nenhuma notificação nova</small>
                    </li>
                `;
                return;
            }

            let html = '';
            notificacoes.forEach(notificacao => {
                const tempoAtras = calcularTempoAtras(notificacao.created_at);
                html += `
                    <li class="notification-item">
                        <div class="notification-icon">
                            <i class="${notificacao.icone}"></i>
                        </div>
                        <div>
                            <div class="notification-title">${notificacao.titulo}</div>
                            <div class="notification-time">${tempoAtras}</div>
                        </div>
                    </li>
                `;
            });

            container.innerHTML = html;
        }

        // Função para marcar notificação como lida
        function marcarComoLida(id) {
            fetch(`{{ url('notificacoes/marcar-lida') }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        carregarNotificacoes();
                    }
                })
                .catch(error => console.error('Erro ao marcar como lida:', error));
        }

        // Função para excluir notificação
        function excluirNotificacao(id) {
            if (confirm('Tem certeza que deseja excluir esta notificação?')) {
                fetch(`{{ url('notificacoes') }}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            carregarNotificacoes();
                        }
                    })
                    .catch(error => console.error('Erro ao excluir notificação:', error));
            }
        }

        // Função para marcar todas como lidas
        document.getElementById('marcar-todas-lidas').addEventListener('click', function() {
            fetch('{{ route('notificacoes.marcar-todas-lidas') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        carregarNotificacoes();
                    }
                })
                .catch(error => console.error('Erro ao marcar todas como lidas:', error));
        });

        // Função para calcular tempo atrás
        function calcularTempoAtras(data) {
            const agora = new Date();
            const dataNotificacao = new Date(data);
            const diffMs = agora - dataNotificacao;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);

            if (diffMins < 1) return 'Agora mesmo';
            if (diffMins < 60) return `Há ${diffMins} minuto${diffMins > 1 ? 's' : ''}`;
            if (diffHours < 24) return `Há ${diffHours} hora${diffHours > 1 ? 's' : ''}`;
            return `Há ${diffDays} dia${diffDays > 1 ? 's' : ''}`;
        }

        // Função para obter classe CSS baseada no tipo
        function getTipoClass(tipo) {
            switch (tipo) {
                case 'success':
                    return 'text-success';
                case 'warning':
                    return 'text-warning';
                case 'danger':
                    return 'text-danger';
                default:
                    return 'text-info';
            }
        }
    </script>

    @stack('scripts')
</body>

</html>
