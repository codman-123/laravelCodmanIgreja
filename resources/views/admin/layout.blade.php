<!DOCTYPE html>
<!-- VERSION: {{ time() }} -->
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

    @stack('styles')
<<<<<<< HEAD
=======

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('dataTable/dataTables.bootstrap5.min.css') }}">
>>>>>>> morgado_prod_v1
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="active">
            <div class="sidebar-header">
                @php $user = auth()->user(); @endphp
                @if ($user && $user->nivel_acesso_id == 4)
                    <h3>Painel do Aluno</h3>
                    <div class="logo-small">PA</div>
                @else
                    <h3>Igreja Graça</h3>
                    <div class="logo-small">IG</div>
                @endif
            </div>

            <ul class="list-unstyled components">
                @php $user = auth()->user(); @endphp
                @if ($user && $user->nivel_acesso_id == 3)
                    <li>
                        <a href="{{ route('admin.menu.avaliacao.index') }}">
                            <i class="fas fa-clipboard-check"></i> <span>Avaliações</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.frequencia.index') }}">
                            <i class="fas fa-clipboard"></i> <span>Frequência</span>
                        </a>
                    </li>
                    <li>
                        <a href="#ministeriosSubmenu" data-bs-toggle="collapse" aria-expanded="false"
                            class="dropdown-toggle">
                            <i class="fas fa-users-cog"></i> <span>Usuários</span>
                        </a>
                        <ul class="collapse list-unstyled" id="ministeriosSubmenu">
                            <li>
                                <a href="{{ route('admin.menu.usuario.meus-alunos') }}">
                                    <i class="fas fa-users"></i> <span>Meus Alunos</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @elseif($user && $user->nivel_acesso_id == 4)
                    <li>
                        <a href="{{ route('aluno.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('aluno.perfil') }}">
                            <i class="fas fa-user"></i> <span>Meu Perfil</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('aluno.disciplinas') }}">
                            <i class="fas fa-book"></i> <span>Minhas Disciplinas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('aluno.avaliacoes') }}">
                            <i class="fas fa-clipboard-check"></i> <span>Minhas Avaliações</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('aluno.frequencias') }}">
                            <i class="fas fa-clipboard"></i> <span>Minhas Frequências</span>
                        </a>
                    </li>
                @else
                    @cannot('professor', auth()->user())
                        <li>
                            <a href="{{ route('admin.menu.usuario.index') }}"><i class="fas fa-users"></i> Utilizador</a>
                        </li>
                    @endcannot
                    <li>
                        <a href="#cultoSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                            <i class="fas fa-church"></i> <span>Acadêmico</span>
                        </a>
                        <ul class="collapse list-unstyled" id="cultoSubmenu">
                            @cannot('professor', auth()->user())
                                <li>
                                    <a href="{{ route('admin.menu.curso.index') }}"><i class="fas fa-book"></i> Cursos</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-chalkboard-teacher"></i> Disciplinas</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.menu.turma.index') }}"><i class="fas fa-users"></i> Turmas</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.menu.matricula.index') }}"><i
                                            class="fas fa-user-graduate"></i> Matrículas</a>
                                </li>
                                 <li>
                                    <a href="{{ route('admin.menu.modulo.index') }}"><i
                                            class="fas fa-user-graduate"></i> Módulos</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.menu.alunos.documentos.index') }}"><i
                                            class="fas fa-user-graduate"></i>Documentos dos Alunos</a>
                                </li>
                            @endcannot
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.avaliacao.index') }}">
                            <i class="fas fa-clipboard-check"></i> <span>Avaliações</span>
                        </a>
                    </li>
                    @cannot('professor', auth()->user())
                        <li>
                            <a href="{{ route('admin.menu.actividade.index') }}">
                                <i class="fas fa-clipboard"></i> <span>Atividades</span>
                            </a>
                        </li>
                    @endcannot
                    <li>
                        <a href="{{ route('admin.menu.submodulo.index') }}"><i class="fas fa-users"></i> Submodulo</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.frequencia.index') }}">
                            <i class="fas fa-clipboard"></i> <span>Frequência</span>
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
                    @if ($user && $user->nivel_acesso_id == 1)
                        <li>
                            <a href="{{ route('admin.menu.provincia.index') }}"><i class="fas fa-map"></i>
                                Províncias</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.municipio.index') }}"><i class="fas fa-city"></i>
                                Municípios</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu.sede.index') }}"><i class="fas fa-church"></i> Sedes</a>
                        </li>
                    @endif
                    <li>
                        @cannot('professor', auth()->user())
                            <ul class="collapse list-unstyled" id="ministeriosSubmenu">


                            </ul>
                        @else
                            <ul class="collapse list-unstyled" id="ministeriosSubmenu">
                                <li>
                                    <a href="{{ route('admin.menu.usuario.meus-alunos') }}">
                                        <i class="fas fa-users"></i> <span>Meus Alunos</span>
                                    </a>
                                </li>
                            </ul>
                        @endcannot
                    </li>
                @endif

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
                                <i class="fas fa-envelope fa-lg"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    5
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messageDropdown">
                                <li>
                                    <h6 class="dropdown-header">Mensagens</h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">
                                        <div class="d-flex">
                                            <img src="{{ asset('images/member1.jpg') }}" alt="Membro"
                                                class="rounded-circle me-2" width="40">
                                            <div>
                                                <p class="mb-0 fw-bold">Maria Silva</p>
                                                <p class="mb-0 small text-muted">Preciso de ajuda com...</p>
                                                <p class="mb-0 small text-muted">Há 5 minutos</p>
                                            </div>
                                        </div>
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">
                                        <div class="d-flex">
                                            <img src="{{ asset('images/member2.jpg') }}" alt="Membro"
                                                class="rounded-circle me-2" width="40">
                                            <div>
                                                <p class="mb-0 fw-bold">José Santos</p>
                                                <p class="mb-0 small text-muted">Sobre o evento de...</p>
                                                <p class="mb-0 small text-muted">Há 30 minutos</p>
                                            </div>
                                        </div>
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as mensagens</a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown me-3 position-relative">
                            <a href="#" class="text-dark position-relative" id="notificationDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    3
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                <li>
                                    <h6 class="dropdown-header">Notificações</h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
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
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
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
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas as notificações</a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ auth()->check() && auth()->user()->foto_perfil ? asset(auth()->user()->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->check() ? (auth()->user()->name . ' ' . auth()->user()->sobrenome) : 'Visitante') . '&background=198754&color=fff' }}"
                                    alt="Perfil" class="rounded-circle me-2" width="40">
                                <span>
                                    @if(auth()->check())
                                        {{ auth()->user()->name }} {{ auth()->user()->sobrenome }}
                                    @endif
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Meu
                                        Perfil</a></li>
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
                @yield('content')
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Additional Scripts -->
    @stack('scripts')
    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
=======
    <!-- jQuery + DataTables JS + SweetAlert2 -->
    <script src="{{ asset('jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('dataTable/jquery.dataTables.min.js')  }}"></script>
    <script src="{{ asset('dataTable/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('swalert/sweetalert2@11.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
        $('table').attr('id', 'myTable');
    </script>

     @if (session('error'))
        <script>
            Swal.fire({
                title: 'Erro',
                text: '{{ session("error") }}',
                icon: 'error',
                width: 400,
                heightAuto: false,
                showConfirmButton: false,
                timer: 5000,
            });
        </script>
    @endif

    @if (session('success_alert'))
        <script>
            Swal.fire({
                title: 'Sucesso',
                text: '{{ session("success") }}',
                icon: 'success',
                width: 400,
                heightAuto: false,
                showConfirmButton: false,
                timer: 5000,
            });
        </script>
    @endif


    @if (session('info'))
        <script>
            Swal.fire({
                title: 'Info',
                text: '{{ session("info") }}',
                icon: 'warning',
                width: 400,
                heightAuto: false,
                showConfirmButton: false,
                timer: 5000,
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            window.onload = function () {
                var myModal = new bootstrap.Modal(document.getElementById('modalCreate'));
                myModal.show();
            };
        </script>
    @endif

    <!-- Additional Scripts -->
    @stack('scripts')


    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
>>>>>>> morgado_prod_v1
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/sweetalert2.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Selecione',
                language: 'pt-BR'
            });

<<<<<<< HEAD
            // SweetAlert2 para mensagens de sucesso
=======
            /* // SweetAlert2 para mensagens de sucesso
>>>>>>> morgado_prod_v1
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
<<<<<<< HEAD
            @endif
=======
            @endif */
>>>>>>> morgado_prod_v1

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
        });
    </script>
</body>

<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> morgado_prod_v1
