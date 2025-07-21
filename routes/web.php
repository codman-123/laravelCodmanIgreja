<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('users.paginaPricipal.inicio');
})->name('home');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/auth', [App\Http\Controllers\Auth\AuthController::class, 'auth'])->name('auth');

    Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'login'])->name('login');
    Route::get('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');
    
    // Rotas para autenticação social
    Route::get('/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('google');
    Route::get('/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');
    
    // Rotas para recuperação de senha
    Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {

    // Rotas do Admin
    Route::prefix('admin')->group(function () {
         //Rotas da dashboard
        Route::prefix('dashboard')->group(function(){
            Route::get('/professor', [App\Http\Controllers\Auth\DashboardController::class, 'professor'])->name('admin.menu.professor');
            Route::get('/secretario', [App\Http\Controllers\Auth\DashboardController::class, 'secretario'])->name('admin.menu.secretario');
        
        });
        Route::get('/matriculas', [App\Http\Controllers\Admin\MatriculoController::class, 'index'])->name('menu.matricula.index');
        // Rotas do Menu Admin
        Route::prefix('menu')->group(function () {
            
            
            Route::get('/', [App\Http\Controllers\Auth\DashboardController::class, 'index'])->name('admin.menu.index');
            
            // Rotas de Avaliações
            Route::prefix('avaliacoes')->name('admin.menu.avaliacao.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\AvaliacaoController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'store'])->name('store');
                Route::post('/multiple', [App\Http\Controllers\Admin\AvaliacaoController::class, 'storeMultiple'])->name('storeMultiple');
                Route::get('/turma/{turma_id}/alunos', [App\Http\Controllers\Admin\AvaliacaoController::class, 'getAlunosPorTurma'])->name('alunos-por-turma');
                Route::get('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'show'])->name('show');
                Route::get('/{avaliacao}/edit', [App\Http\Controllers\Admin\AvaliacaoController::class, 'edit'])->name('edit');
                Route::put('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'update'])->name('update');
                Route::delete('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'destroy'])->name('destroy');
            });


            // Rotas de Província
            Route::prefix('provincia')->name('admin.menu.provincia.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\ProvinciaController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'store'])->name('store');
                Route::get('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'show'])->name('show');
                Route::get('/{provincia}/edit', [App\Http\Controllers\Admin\ProvinciaController::class, 'edit'])->name('edit');
                Route::put('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'update'])->name('update');
                Route::delete('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Município
            Route::prefix('municipio')->name('admin.menu.municipio.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\MunicipioController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\MunicipioController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\MunicipioController::class, 'store'])->name('store');
                Route::get('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'show'])->name('show');
                Route::get('/{municipio}/edit', [App\Http\Controllers\Admin\MunicipioController::class, 'edit'])->name('edit');
                Route::put('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'update'])->name('update');
                Route::delete('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Sedes
            Route::prefix('sedes')->name('admin.menu.sede.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\SedeController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\SedeController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\SedeController::class, 'store'])->name('store');
                Route::get('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'show'])->name('show');
                Route::get('/{sede}/edit', [App\Http\Controllers\Auth\SedeController::class, 'edit'])->name('edit');
                Route::put('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'update'])->name('update');
                Route::delete('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Usuarios
            Route::prefix('usuarios')->name('admin.menu.usuario.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
                Route::get('/professores', [App\Http\Controllers\Admin\UserController::class, 'professores'])->name('professores');
                Route::get('/alunos', [App\Http\Controllers\Admin\UserController::class, 'alunos'])->name('alunos');
                Route::get('/meus-alunos', [App\Http\Controllers\Admin\UserController::class, 'meusAlunos'])->name('meus-alunos');
                Route::get('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('show');
                Route::get('/{usuario}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
                Route::put('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
                Route::delete('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Documentos dos alunos
            Route::prefix('alunos/documentos')->name('admin.menu.alunos.documentos.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'index'])->name('index');
                Route::post('/store', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'store'])->name('store');
                Route::get('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'show'])->name('show');
                Route::put('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'update'])->name('update');
                Route::delete('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Turmas
             Route::prefix('turmas')->name('admin.menu.turma.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\TurmaController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\TurmaController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\TurmaController::class, 'store'])->name('store');
                Route::get('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'show'])->name('show');
                Route::get('/{turma}/edit', [App\Http\Controllers\Admin\TurmaController::class, 'edit'])->name('edit');
                Route::put('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'update'])->name('update');
                Route::delete('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Frequencias

            Route::prefix('frequencias')->name('admin.menu.frequencia.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaController::class, 'index'])->name('index');
                Route::get('/turma/{turma_id}/alunos', [App\Http\Controllers\Admin\FrequenciaController::class, 'getAlunosPorTurma'])->name('alunos-por-turma');
                Route::post('/multiple', [App\Http\Controllers\Admin\FrequenciaController::class, 'storeMultiple'])->name('storeMultiple');
                Route::get('/turma/{turma_id}/relatorio', [App\Http\Controllers\Admin\FrequenciaController::class, 'gerarRelatorioPresenca'])->name('admin.menu.frequencia.relatorio');
            });
            
            // Rotas de Frequência de Atividades
            Route::prefix('frequencia-actividade')->name('admin.menu.frequencia_actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'index'])->name('index');
                Route::get('/atividade/{id}/dados', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getDadosActividade'])->name('dados_atividade');
                Route::get('/atividade/{id}/relatorio', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'gerarRelatorioPresencaAtividade'])->name('relatorio');
                Route::post('/store', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'store'])->name('store');
                Route::get('/usuarios-por-sede', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getUsuariosPorSede'])->name('usuarios-por-sede');
            });
             Route::prefix('submodulo')->name('admin.menu.submodulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\SubmoduloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\SubmoduloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\SubmoduloController::class, 'store'])->name('store');
                Route::get('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'show'])->name('show');
                Route::get('/{submodulo}/edit', [App\Http\Controllers\Admin\SubmoduloController::class, 'edit'])->name('edit');
                Route::put('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'update'])->name('update');
                Route::delete('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Matrículas
            Route::prefix('matricula')->name('admin.menu.matricula.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\MatriculoController::class, 'index'])->name('index');
                Route::get('/lote', [App\Http\Controllers\Admin\MatriculoController::class, 'matriculaLote'])->name('lote');
                Route::post('/', [App\Http\Controllers\Admin\MatriculoController::class, 'store'])->name('store');
                Route::put('/{matricula}', [App\Http\Controllers\Admin\MatriculoController::class, 'update'])->name('update');
                Route::delete('/{matricula}', [App\Http\Controllers\Admin\MatriculoController::class, 'destroy'])->name('destroy');
                
                // Rotas AJAX
                Route::get('/usuarios-nao-matriculados', [App\Http\Controllers\Admin\MatriculoController::class, 'getUsuariosNaoMatriculados'])->name('usuarios-nao-matriculados');
                Route::get('/verificar-capacidade-turma', [App\Http\Controllers\Admin\MatriculoController::class, 'verificarCapacidadeTurma'])->name('verificar-capacidade-turma');
                Route::get('/turmas-por-categoria', [App\Http\Controllers\Admin\MatriculoController::class, 'getTurmasPorCategoria'])->name('turmas-por-categoria');
                Route::post('/matricular-em-lote', [App\Http\Controllers\Admin\MatriculoController::class, 'matricularEmLote'])->name('matricular-em-lote');
            });

            // Rotas de Actividades
            Route::prefix('actividades')->name('admin.menu.actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ActividadeController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ActividadeController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ActividadeController::class, 'store'])->name('store');
                Route::get('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'show'])->name('show');
                Route::get('/{actividade}/edit', [App\Http\Controllers\Auth\ActividadeController::class, 'edit'])->name('edit');
                Route::put('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'update'])->name('update');
                Route::delete('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Cursos
            Route::prefix('academico/cursos')->name('admin.menu.curso.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\CursoController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\CursoController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\CursoController::class, 'store'])->name('store');
                Route::get('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'show'])->name('show');
                Route::get('/{curso}/edit', [App\Http\Controllers\Auth\CursoController::class, 'edit'])->name('edit');
                Route::put('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'update'])->name('update');
                Route::delete('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'destroy'])->name('destroy');
            });
               // Rotas de Cursos
            Route::prefix('academico/modulos')->name('admin.menu.modulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ModuloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ModuloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ModuloController::class, 'store'])->name('store');
                Route::get('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'show'])->name('show');
                Route::get('/{modulo}/edit', [App\Http\Controllers\Auth\ModuloController::class, 'edit'])->name('edit');
                Route::put('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'update'])->name('update');
                Route::delete('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'destroy'])->name('destroy');
            });
             // Rotas de Frequencias de Atividades
            Route::prefix('frequencia-actividade')->name('admin.menu.frequencia_actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'index'])->name('index');
                Route::get('/usuarios', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getUsuariosPorSede'])->name('usuarios-por-sede');
                Route::post('/registrar', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'store'])->name('store');
            });
               // Rotas de Cursos
            Route::prefix('academico/modulos')->name('admin.menu.modulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ModuloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ModuloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ModuloController::class, 'store'])->name('store');
                Route::get('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'show'])->name('show');
                Route::get('/{modulo}/edit', [App\Http\Controllers\Auth\ModuloController::class, 'edit'])->name('edit');
                Route::put('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'update'])->name('update');
                Route::delete('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'destroy'])->name('destroy');
            });
            
        });
    });

    Route::prefix('relatorios')->group(function() {
        Route::get('', [App\Http\Controllers\Admin\RelatorioController::class, 'index'])->name('admin.relatorios.index');
        Route::get('alunos', [App\Http\Controllers\Admin\RelatorioController::class, 'alunos'])->name('admin.relatorios.alunos');
        Route::get('turmas', [App\Http\Controllers\Admin\RelatorioController::class, 'turmas'])->name('admin.relatorios.turmas');
        Route::get('frequencia', [App\Http\Controllers\Admin\RelatorioController::class, 'frequencia'])->name('admin.relatorios.frequencia');
        Route::get('matriculas', [App\Http\Controllers\Admin\RelatorioController::class, 'matriculas'])->name('admin.relatorios.matriculas');
        Route::get('avaliacoes', [App\Http\Controllers\Admin\RelatorioController::class, 'avaliacoes'])->name('admin.relatorios.avaliacoes');
        Route::get('modulos', [App\Http\Controllers\Admin\RelatorioController::class, 'modulos'])->name('admin.relatorios.modulos');
        Route::get('submodulos', [App\Http\Controllers\Admin\RelatorioController::class, 'modulos'])->name('admin.relatorios.submodulos');
        Route::get('cursos', [App\Http\Controllers\Admin\RelatorioController::class, 'cursos'])->name('admin.relatorios.cursos');
        Route::get('sedes', [App\Http\Controllers\Admin\RelatorioController::class, 'sedes'])->name('admin.relatorios.sedes');
        Route::get('actividades', [App\Http\Controllers\Admin\RelatorioController::class, 'actividades'])->name('admin.relatorios.actividades');
        Route::get('municipios', [App\Http\Controllers\Admin\RelatorioController::class, 'municipios'])->name('admin.relatorios.municipios');
        Route::get('provincias', [App\Http\Controllers\Admin\RelatorioController::class, 'provincias'])->name('admin.relatorios.provincias');
    });

    Route::prefix('relatoriosSecretarario')->group(function() {
        Route::get('/', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'indexSecretario'])->name('admin.relatorios.indexSecretario');
        Route::get('alunos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'alunosSecretario'])->name('admin.relatorios.alunosSecretario');
        Route::get('turmas', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'turmasSecretario'])->name('admin.relatorios.turmasSecretario');
        Route::get('frequencia', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'frequenciaSecretario'])->name('admin.relatorios.frequenciaSecretario');
        Route::get('matriculas', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'matriculasSecretario'])->name('admin.relatorios.matriculasSecretario');
        Route::get('avaliacoes', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'avaliacoesSecretario'])->name('admin.relatorios.avaliacoesSecretario');
        Route::get('modulos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'modulosSecretario'])->name('admin.relatorios.modulosSecretario');
        Route::get('submodulos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'modulosSecretario'])->name('admin.relatorios.submodulosSecretario');
        Route::get('cursos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'cursosSecretario'])->name('admin.relatorios.cursosSecretario');
        Route::get('sedes', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'sedesSecretario'])->name('admin.relatorios.sedesSecretario');
        Route::get('actividades', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'actividadesSecretario'])->name('admin.relatorios.actividadesSecretario');
        Route::get('municipios', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'municipiosSecretario'])->name('admin.relatorios.municipiosSecretario');
        Route::get('provincias', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'provinciasSecretario'])->name('admin.relatorios.provinciasSecretario');
    });

    //Routas para o usuario
    Route::prefix('usuario')->group(function () {
        Route::prefix('menu')->group(function () {
            Route::prefix('homeUser')->name('homeUser.')->group(function () {
                Route::get('/', [App\Http\Controllers\UserHome\UserHomeController::class, 'inicio'])->name('inicio');
                Route::get('/perfil', [App\Http\Controllers\UserHome\UserHomeController::class, 'perfil'])->name('perfil');
                Route::get('/actividades', [App\Http\Controllers\UserHome\UserHomeController::class, 'actividades'])->name('actividades');
                Route::get('/cursos', [App\Http\Controllers\UserHome\UserHomeController::class, 'cursos'])->name('cursos');
                Route::get('/detalhesactivides', [App\Http\Controllers\UserHome\UserHomeController::class, 'detalhesactivides'])->name('detalhesactivides');
                Route::get('/detalhesCursos', [App\Http\Controllers\UserHome\UserHomeController::class, 'detalhesCursos'])->name('detalhesCursos');
                Route::get('/sobreAcerca', [App\Http\Controllers\UserHome\UserHomeController::class, 'sobreAcerca'])->name('sobreAcerca');
                Route::get('/sobreAcerca', [App\Http\Controllers\UserHome\UserHomeController::class, 'sobreAcerca'])->name('sobreAcerca');
            });

            Route::prefix('painelUser')->name('painelUser.')->group(function () {
                Route::get('', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserInicio'])->name('DashUserInicio');
                Route::get('/DashUserActividades', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserActividades'])->name('DashUserActividades');
                Route::get('/DashUserCursos', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserCursos'])->name('DashUserCursos');
                Route::get('/DashUserDetalhesCurso/{curso}', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserDetalhesCurso'])->name('DashUserDetalhesCurso');
                Route::get('/DashUserdetalhes', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserdetalhes'])->name('DashUserdetalhes');
                Route::get('/detalhesActidades', [App\Http\Controllers\UserHome\DashboardUserController::class, 'detalhesActidades'])->name('detalhesActidades');
                Route::get('/etitarPerfil', [App\Http\Controllers\UserHome\DashboardUserController::class, 'etitarPerfil'])->name('etitarPerfil');
                Route::get('/DashUserCertificados', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserCertificados'])->name('DashUserCertificados');
            });
        });
    });
});



// Rotas do Painel do Aluno (usando o layout do admin)
Route::prefix('aluno')->middleware(['auth'])->name('aluno.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Aluno\AlunoController::class, 'dashboard'])->name('dashboard');
    Route::get('/perfil', [App\Http\Controllers\Aluno\AlunoController::class, 'perfil'])->name('perfil');
    Route::post('/perfil/editar', [App\Http\Controllers\Aluno\AlunoController::class, 'editarPerfil'])->name('perfil.editar');
    Route::get('/disciplinas', [App\Http\Controllers\Aluno\AlunoController::class, 'disciplinas'])->name('disciplinas');
    Route::get('/avaliacoes', [App\Http\Controllers\Aluno\AlunoController::class, 'avaliacoes'])->name('avaliacoes');
    Route::get('/frequencias', [App\Http\Controllers\Aluno\AlunoController::class, 'frequencias'])->name('frequencias');
    Route::get('/actividades', [App\Http\Controllers\Aluno\AlunoController::class, 'actividades'])->name('actividades');
});

// Rotas de Notificações
Route::middleware(['auth'])->prefix('notificacoes')->name('notificacoes.')->group(function () {
    Route::get('/', [App\Http\Controllers\NotificacaoController::class, 'index'])->name('index');
    Route::get('/get', [App\Http\Controllers\NotificacaoController::class, 'getNotificacoes'])->name('get');
    Route::post('/marcar-lida/{id}', [App\Http\Controllers\NotificacaoController::class, 'marcarComoLida'])->name('marcar-lida');
    Route::post('/marcar-todas-lidas', [App\Http\Controllers\NotificacaoController::class, 'marcarTodasComoLidas'])->name('marcar-todas-lidas');
    Route::delete('/{id}', [App\Http\Controllers\NotificacaoController::class, 'destroy'])->name('destroy');
});

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('users.paginaPricipal.inicio');
})->name('home');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/auth', [App\Http\Controllers\Auth\AuthController::class, 'auth'])->name('auth');

    Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'login'])->name('login');
    Route::get('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');
    
    // Rotas para autenticação social
    Route::get('/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('google');
    Route::get('/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');
    
    // Rotas para recuperação de senha
    Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::get('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::get('/verify-code', [App\Http\Controllers\Auth\PasswordResetController::class, 'showVerifyCodeForm'])->name('verify.token');
    Route::post('/verify-code', [App\Http\Controllers\Auth\PasswordResetController::class, 'verifyCode'])->name('verify.code');
    Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'resetPassword'])->name('password.update');
    Route::get('/verify-code', [App\Http\Controllers\Auth\PasswordResetController::class, 'showVerifyCodeForm'])->name('verify.token');
    Route::post('/verify-code', [App\Http\Controllers\Auth\PasswordResetController::class, 'verifyCode'])->name('verify.code');
    Route::post('/reset-password', [App\Http\Controllers\Auth\PasswordResetController::class, 'resetPassword'])->name('password.update');
}); 

// Rotas para recuperação de senha via telefone
Route::get('/forgot-password-phone', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'showForgotPhoneForm'])->name('password.request.phone');
Route::post('/forgot-password-phone', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'sendResetCode'])->name('password.email.phone');
Route::get('/reset-password-phone', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'showResetPhoneForm'])->name('password.reset.phone');
Route::post('/reset-password-phone', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'verifyCode'])->name('password.verify.code');
Route::get('/new-password', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'showNewPasswordForm'])->name('password.new-password');
Route::post('/new-password', [\App\Http\Controllers\Auth\ForgotPasswordPhoneController::class, 'resetPassword'])->name('password.update.phone');

Route::middleware(['auth'])->group(function () {

    // Rotas do Admin
    Route::prefix('admin')->group(function () {
         //Rotas da dashboard
        Route::prefix('dashboard')->group(function(){
            Route::get('/professor', [App\Http\Controllers\Auth\DashboardController::class, 'professor'])->name('admin.menu.professor');
            Route::get('/secretario', [App\Http\Controllers\Auth\DashboardController::class, 'secretario'])->name('admin.menu.secretario');
        
        });
        Route::get('/matriculas', [App\Http\Controllers\Admin\MatriculoController::class, 'index'])->name('menu.matricula.index');
        // Rotas do Menu Admin
        Route::prefix('menu')->group(function () {
            
            
            Route::get('/', [App\Http\Controllers\Auth\DashboardController::class, 'index'])->name('admin.menu.index');
            
            // Rotas de Avaliações
            Route::prefix('avaliacoes')->name('admin.menu.avaliacao.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\AvaliacaoController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'store'])->name('store');
                Route::post('/multiple', [App\Http\Controllers\Admin\AvaliacaoController::class, 'storeMultiple'])->name('storeMultiple');
                Route::get('/turma/{turma_id}/alunos', [App\Http\Controllers\Admin\AvaliacaoController::class, 'getAlunosPorTurma'])->name('alunos-por-turma');
                Route::get('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'show'])->name('show');
                Route::get('/{avaliacao}/edit', [App\Http\Controllers\Admin\AvaliacaoController::class, 'edit'])->name('edit');
                Route::put('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'update'])->name('update');
                Route::delete('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'destroy'])->name('destroy');
            });


            // Rotas de Província
            Route::prefix('provincia')->name('admin.menu.provincia.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\ProvinciaController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'store'])->name('store');
                Route::get('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'show'])->name('show');
                Route::get('/{provincia}/edit', [App\Http\Controllers\Admin\ProvinciaController::class, 'edit'])->name('edit');
                Route::put('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'update'])->name('update');
                Route::delete('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Município
            Route::prefix('municipio')->name('admin.menu.municipio.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\MunicipioController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\MunicipioController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\MunicipioController::class, 'store'])->name('store');
                Route::get('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'show'])->name('show');
                Route::get('/{municipio}/edit', [App\Http\Controllers\Admin\MunicipioController::class, 'edit'])->name('edit');
                Route::put('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'update'])->name('update');
                Route::delete('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Sedes
            Route::prefix('sedes')->name('admin.menu.sede.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\SedeController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\SedeController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\SedeController::class, 'store'])->name('store');
                Route::get('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'show'])->name('show');
                Route::get('/{sede}/edit', [App\Http\Controllers\Auth\SedeController::class, 'edit'])->name('edit');
                Route::put('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'update'])->name('update');
                Route::delete('/{sede}', [App\Http\Controllers\Auth\SedeController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Usuarios
            Route::prefix('usuarios')->name('admin.menu.usuario.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
                Route::get('/professores', [App\Http\Controllers\Admin\UserController::class, 'professores'])->name('professores');
                Route::get('/alunos', [App\Http\Controllers\Admin\UserController::class, 'alunos'])->name('alunos');
                Route::get('/meus-alunos', [App\Http\Controllers\Admin\UserController::class, 'meusAlunos'])->name('meus-alunos');
                Route::get('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('show');
                Route::get('/{usuario}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
                Route::put('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
                Route::delete('/{usuario}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Documentos dos alunos
            Route::prefix('alunos/documentos')->name('admin.menu.alunos.documentos.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'index'])->name('index');
                Route::post('/store', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'store'])->name('store');
                Route::get('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'show'])->name('show');
                Route::put('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'update'])->name('update');
                Route::delete('/{documento}', [App\Http\Controllers\Admin\DocumentosAlunoController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Turmas
             Route::prefix('turmas')->name('admin.menu.turma.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\TurmaController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\TurmaController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\TurmaController::class, 'store'])->name('store');
                Route::get('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'show'])->name('show');
                Route::get('/{turma}/edit', [App\Http\Controllers\Admin\TurmaController::class, 'edit'])->name('edit');
                Route::put('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'update'])->name('update');
                Route::delete('/{turma}', [App\Http\Controllers\Admin\TurmaController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Frequencias

            Route::prefix('frequencias')->name('admin.menu.frequencia.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaController::class, 'index'])->name('index');
                Route::get('/turma/{turma_id}/alunos', [App\Http\Controllers\Admin\FrequenciaController::class, 'getAlunosPorTurma'])->name('alunos-por-turma');
                Route::post('/multiple', [App\Http\Controllers\Admin\FrequenciaController::class, 'storeMultiple'])->name('storeMultiple');
                Route::get('/turma/{turma_id}/relatorio', [App\Http\Controllers\Admin\FrequenciaController::class, 'gerarRelatorioPresenca'])->name('admin.menu.frequencia.relatorio');
            });
            
            // Rotas de Frequência de Atividades
            Route::prefix('frequencia-actividade')->name('admin.menu.frequencia_actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'index'])->name('index');
                Route::get('/atividade/{id}/dados', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getDadosActividade'])->name('dados_atividade');
                Route::get('/atividade/{id}/relatorio', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'gerarRelatorioPresencaAtividade'])->name('relatorio');
                Route::post('/store', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'store'])->name('store');
                Route::get('/usuarios-por-sede', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getUsuariosPorSede'])->name('usuarios-por-sede');
            });
             Route::prefix('submodulo')->name('admin.menu.submodulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\SubmoduloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Admin\SubmoduloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Admin\SubmoduloController::class, 'store'])->name('store');
                Route::get('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'show'])->name('show');
                Route::get('/{submodulo}/edit', [App\Http\Controllers\Admin\SubmoduloController::class, 'edit'])->name('edit');
                Route::put('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'update'])->name('update');
                Route::delete('/{submodulo}', [App\Http\Controllers\Admin\SubmoduloController::class, 'destroy'])->name('destroy');
            });

            // Rotas de Matrículas
            Route::prefix('matricula')->name('admin.menu.matricula.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\MatriculoController::class, 'index'])->name('index');
                Route::get('/lote', [App\Http\Controllers\Admin\MatriculoController::class, 'matriculaLote'])->name('lote');
                Route::post('/', [App\Http\Controllers\Admin\MatriculoController::class, 'store'])->name('store');
                Route::put('/{matricula}', [App\Http\Controllers\Admin\MatriculoController::class, 'update'])->name('update');
                Route::delete('/{matricula}', [App\Http\Controllers\Admin\MatriculoController::class, 'destroy'])->name('destroy');
                
                // Rotas AJAX
                Route::get('/usuarios-nao-matriculados', [App\Http\Controllers\Admin\MatriculoController::class, 'getUsuariosNaoMatriculados'])->name('usuarios-nao-matriculados');
                Route::get('/verificar-capacidade-turma', [App\Http\Controllers\Admin\MatriculoController::class, 'verificarCapacidadeTurma'])->name('verificar-capacidade-turma');
                Route::get('/turmas-por-categoria', [App\Http\Controllers\Admin\MatriculoController::class, 'getTurmasPorCategoria'])->name('turmas-por-categoria');
                Route::post('/matricular-em-lote', [App\Http\Controllers\Admin\MatriculoController::class, 'matricularEmLote'])->name('matricular-em-lote');
            });

            // Rotas de Actividades
            Route::prefix('actividades')->name('admin.menu.actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ActividadeController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ActividadeController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ActividadeController::class, 'store'])->name('store');
                Route::get('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'show'])->name('show');
                Route::get('/{actividade}/edit', [App\Http\Controllers\Auth\ActividadeController::class, 'edit'])->name('edit');
                Route::put('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'update'])->name('update');
                Route::delete('/{actividade}', [App\Http\Controllers\Auth\ActividadeController::class, 'destroy'])->name('destroy');
            });
            // Rotas de Cursos
            Route::prefix('academico/cursos')->name('admin.menu.curso.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\CursoController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\CursoController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\CursoController::class, 'store'])->name('store');
                Route::get('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'show'])->name('show');
                Route::get('/{curso}/edit', [App\Http\Controllers\Auth\CursoController::class, 'edit'])->name('edit');
                Route::put('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'update'])->name('update');
                Route::delete('/{curso}', [App\Http\Controllers\Auth\CursoController::class, 'destroy'])->name('destroy');
            });
               // Rotas de Cursos
            Route::prefix('academico/modulos')->name('admin.menu.modulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ModuloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ModuloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ModuloController::class, 'store'])->name('store');
                Route::get('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'show'])->name('show');
                Route::get('/{modulo}/edit', [App\Http\Controllers\Auth\ModuloController::class, 'edit'])->name('edit');
                Route::put('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'update'])->name('update');
                Route::delete('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'destroy'])->name('destroy');
            });
             // Rotas de Frequencias de Atividades
            Route::prefix('frequencia-actividade')->name('admin.menu.frequencia_actividade.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'index'])->name('index');
                Route::get('/usuarios', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'getUsuariosPorSede'])->name('usuarios-por-sede');
                Route::post('/registrar', [App\Http\Controllers\Admin\FrequenciaActividadeController::class, 'store'])->name('store');
            });
               // Rotas de Cursos
            Route::prefix('academico/modulos')->name('admin.menu.modulo.')->group(function () {
                Route::get('/', [App\Http\Controllers\Auth\ModuloController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Auth\ModuloController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Auth\ModuloController::class, 'store'])->name('store');
                Route::get('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'show'])->name('show');
                Route::get('/{modulo}/edit', [App\Http\Controllers\Auth\ModuloController::class, 'edit'])->name('edit');
                Route::put('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'update'])->name('update');
                Route::delete('/{modulo}', [App\Http\Controllers\Auth\ModuloController::class, 'destroy'])->name('destroy');
            });
            
        });
    });

    Route::prefix('relatorios')->group(function() {
        Route::get('', [App\Http\Controllers\Admin\RelatorioController::class, 'index'])->name('admin.relatorios.index');
        Route::get('usuarios', [App\Http\Controllers\Admin\RelatorioController::class, 'usuarios'])->name('admin.relatorios.usuarios');
        Route::get('alunos', [App\Http\Controllers\Admin\RelatorioController::class, 'alunos'])->name('admin.relatorios.alunos');
        Route::get('turmas', [App\Http\Controllers\Admin\RelatorioController::class, 'turmas'])->name('admin.relatorios.turmas');
        Route::get('frequencia', [App\Http\Controllers\Admin\RelatorioController::class, 'frequencia'])->name('admin.relatorios.frequencia');
        Route::get('matriculas', [App\Http\Controllers\Admin\RelatorioController::class, 'matriculas'])->name('admin.relatorios.matriculas');
        Route::get('avaliacoes', [App\Http\Controllers\Admin\RelatorioController::class, 'avaliacoes'])->name('admin.relatorios.avaliacoes');
        Route::get('modulos', [App\Http\Controllers\Admin\RelatorioController::class, 'modulos'])->name('admin.relatorios.modulos');
        Route::get('submodulos', [App\Http\Controllers\Admin\RelatorioController::class, 'modulos'])->name('admin.relatorios.submodulos');
        Route::get('cursos', [App\Http\Controllers\Admin\RelatorioController::class, 'cursos'])->name('admin.relatorios.cursos');
        Route::get('sedes', [App\Http\Controllers\Admin\RelatorioController::class, 'sedes'])->name('admin.relatorios.sedes');
        Route::get('actividades', [App\Http\Controllers\Admin\RelatorioController::class, 'actividades'])->name('admin.relatorios.actividades');
        Route::get('municipios', [App\Http\Controllers\Admin\RelatorioController::class, 'municipios'])->name('admin.relatorios.municipios');
        Route::get('provincias', [App\Http\Controllers\Admin\RelatorioController::class, 'provincias'])->name('admin.relatorios.provincias');
    });

    Route::prefix('relatoriosSecretarario')->group(function() {
        Route::get('/', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'indexSecretario'])->name('admin.relatorios.indexSecretario');
        Route::get('usuarios', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'usuariosSecretario'])->name('admin.relatorios.usuariosSecretario');
        Route::get('alunos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'alunosSecretario'])->name('admin.relatorios.alunosSecretario');
        Route::get('turmas', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'turmasSecretario'])->name('admin.relatorios.turmasSecretario');
        Route::get('frequencia', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'frequenciaSecretario'])->name('admin.relatorios.frequenciaSecretario');
        Route::get('matriculas', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'matriculasSecretario'])->name('admin.relatorios.matriculasSecretario');
        Route::get('avaliacoes', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'avaliacoesSecretario'])->name('admin.relatorios.avaliacoesSecretario');
        Route::get('modulos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'modulosSecretario'])->name('admin.relatorios.modulosSecretario');
        Route::get('submodulos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'modulosSecretario'])->name('admin.relatorios.submodulosSecretario');
        Route::get('cursos', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'cursosSecretario'])->name('admin.relatorios.cursosSecretario');
        Route::get('sedes', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'sedesSecretario'])->name('admin.relatorios.sedesSecretario');
        Route::get('actividades', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'actividadesSecretario'])->name('admin.relatorios.actividadesSecretario');
        Route::get('municipios', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'municipiosSecretario'])->name('admin.relatorios.municipiosSecretario');
        Route::get('provincias', [App\Http\Controllers\Admin\RelatorioSecretarioController::class, 'provinciasSecretario'])->name('admin.relatorios.provinciasSecretario');
    });

    //Routas para o usuario
    Route::prefix('usuario')->group(function () {
        Route::prefix('menu')->group(function () {
            Route::prefix('homeUser')->name('homeUser.')->group(function () {
                Route::get('/', [App\Http\Controllers\UserHome\UserHomeController::class, 'inicio'])->name('inicio');
                Route::get('/perfil', [App\Http\Controllers\UserHome\UserHomeController::class, 'perfil'])->name('perfil');
                Route::get('/actividades', [App\Http\Controllers\UserHome\UserHomeController::class, 'actividades'])->name('actividades');
                Route::get('/cursos', [App\Http\Controllers\UserHome\UserHomeController::class, 'cursos'])->name('cursos');
                Route::get('/detalhesactivides', [App\Http\Controllers\UserHome\UserHomeController::class, 'detalhesactivides'])->name('detalhesactivides');
                Route::get('/detalhesCursos', [App\Http\Controllers\UserHome\UserHomeController::class, 'detalhesCursos'])->name('detalhesCursos');
                Route::get('/sobreAcerca', [App\Http\Controllers\UserHome\UserHomeController::class, 'sobreAcerca'])->name('sobreAcerca');
                Route::get('/sobreAcerca', [App\Http\Controllers\UserHome\UserHomeController::class, 'sobreAcerca'])->name('sobreAcerca');
            });

            Route::prefix('painelUser')->name('painelUser.')->group(function () {
                Route::get('', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserInicio'])->name('DashUserInicio');
                Route::get('/DashUserActividades', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserActividades'])->name('DashUserActividades');
                Route::get('/DashUserCursos', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserCursos'])->name('DashUserCursos');
                Route::get('/DashUserDetalhesCurso/{curso}', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserDetalhesCurso'])->name('DashUserDetalhesCurso');
                Route::get('/DashUserdetalhes', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserdetalhes'])->name('DashUserdetalhes');
                Route::get('/detalhesActidades', [App\Http\Controllers\UserHome\DashboardUserController::class, 'detalhesActidades'])->name('detalhesActidades');
                Route::get('/etitarPerfil', [App\Http\Controllers\UserHome\DashboardUserController::class, 'etitarPerfil'])->name('etitarPerfil');
                Route::get('/DashUserCertificados', [App\Http\Controllers\UserHome\DashboardUserController::class, 'DashUserCertificados'])->name('DashUserCertificados');
            });
        });
    });
});



// Rotas do Painel do Aluno (usando o layout do admin)
Route::prefix('aluno')->middleware(['auth'])->name('aluno.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Aluno\AlunoController::class, 'dashboard'])->name('dashboard');
    Route::get('/perfil', [App\Http\Controllers\Aluno\AlunoController::class, 'perfil'])->name('perfil');
    Route::post('/perfil/editar', [App\Http\Controllers\Aluno\AlunoController::class, 'editarPerfil'])->name('perfil.editar');
    Route::get('/disciplinas', [App\Http\Controllers\Aluno\AlunoController::class, 'disciplinas'])->name('disciplinas');
    Route::get('/avaliacoes', [App\Http\Controllers\Aluno\AlunoController::class, 'avaliacoes'])->name('avaliacoes');
    Route::get('/frequencias', [App\Http\Controllers\Aluno\AlunoController::class, 'frequencias'])->name('frequencias');
    Route::get('/actividades', [App\Http\Controllers\Aluno\AlunoController::class, 'actividades'])->name('actividades');
});

// Rotas de Notificações
Route::middleware(['auth'])->prefix('notificacoes')->name('notificacoes.')->group(function () {
    Route::get('/', [App\Http\Controllers\NotificacaoController::class, 'index'])->name('index');
    Route::get('/get', [App\Http\Controllers\NotificacaoController::class, 'getNotificacoes'])->name('get');
    Route::post('/marcar-lida/{id}', [App\Http\Controllers\NotificacaoController::class, 'marcarComoLida'])->name('marcar-lida');
    Route::post('/marcar-todas-lidas', [App\Http\Controllers\NotificacaoController::class, 'marcarTodasComoLidas'])->name('marcar-todas-lidas');
    Route::delete('/{id}', [App\Http\Controllers\NotificacaoController::class, 'destroy'])->name('destroy');
});
