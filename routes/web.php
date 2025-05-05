<?php

use App\Http\Controllers\Auth\ActividadeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\CursoController;
use App\Http\Controllers\Auth\SedeController;
use Illuminate\Support\Facades\Route;

Route::get('/users', function () {
    return view('users.paginaPricipal.inicio');
});

Route::get('/users/cursos', function () {
    return view('users.paginaPricipal.cursos');
});

Route::get('/users/Detalhescursos', function () {
    return view('users.paginaPricipal.detalhesCursos');
});

Route::get('/users/actividades', function () {
    return view('users.paginaPricipal.actividades');
});

Route::get('/users/detalhesactivides', function () {
    return view('users.paginaPricipal.detalhesactividdes');
});


Route::get('/users/perfil', function () {
    return view('users.perfil.index');
});

Route::get('/users/sobre', function () {
    return view('users.paginaPricipal.sobreAcerca');
});

Route::get('/users/perfil/edit', function () {
    return view('users.perfil.etitarPerfil');
});

Route::get('/users/perfil/actividades', function () {
    return view('users.perfil.actividades');
});

Route::get('/users/perfil/actividadesVerperfil', function () {
    return view('users.perfil.detalhesActidades');
});

Route::get('/users/perfil/certificados', function () {
    return view('users.perfil.certificados');
});

Route::get('/users/perfil/datalhes', function () {
    return view('users.perfil.datalhes');
});

Route::get('/users/perfil/curso', function () {
    return view('users.perfil.curso');
});

Route::get('/admin/menu/academico/curso', function () {
    return view('admin.menu.academico.curso');
});


Route::prefix('admin/menu/provincia')->name('admin.menu.provincia.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\ProvinciaController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\ProvinciaController::class, 'store'])->name('store');
    Route::get('/{provincia}/edit', [App\Http\Controllers\Admin\ProvinciaController::class, 'edit'])->name('edit');
    Route::put('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'update'])->name('update');
    Route::delete('/{provincia}', [App\Http\Controllers\Admin\ProvinciaController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin/menu/municipio')->name('admin.menu.municipio.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\MunicipioController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\MunicipioController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\MunicipioController::class, 'store'])->name('store');
    Route::get('/{municipio}/edit', [App\Http\Controllers\Admin\MunicipioController::class, 'edit'])->name('edit');
    Route::put('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'update'])->name('update');
    Route::delete('/{municipio}', [App\Http\Controllers\Admin\MunicipioController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin/menu/avaliacao')->name('admin.menu.avaliacao.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\AvaliacaoController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\AvaliacaoController::class, 'store'])->name('store');
    Route::get('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'show'])->name('show');
    Route::get('/{avaliacao}/edit', [App\Http\Controllers\Admin\AvaliacaoController::class, 'edit'])->name('edit');
    Route::put('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'update'])->name('update');
    Route::delete('/{avaliacao}', [App\Http\Controllers\Admin\AvaliacaoController::class, 'destroy'])->name('destroy');
});

Route::get('/admin/menu/academico/disciplina', function () {
    return view('admin.menu.academico.disciplina');
});

Route::get('/admin/menu/academico/matricula', function () {
    return view('admin.menu.academico.matricula');
});

Route::get('/admin/menu/academico/turma', function () {
    return view('admin.menu.academico.turma');
});

Route::get('/admin/menu/avaliacoes/avaliacoes', function () {
    return view('admin.menu.avaliacoes.avaliacoes');
});

Route::get('/admin/menu/actividades/actividades', function () {
    return view('admin.menu.actividades.actividades');
});

Route::get('/admin/menu/documento/documento', function () {
    return view('admin.menu.documento.documento');
});

Route::get('/admin/menu/fequencia/fequencia', function () {
    return view('admin.menu.fequencia.fequencia');
});

Route::get('/admin/menu/provincia/provincia', function () {
    return view('admin.menu.provincia.provincia');
});

Route::get('/admin/menu/municipio/municipio', function () {
    return view('admin.menu.municipio.municipio');
});

Route::get('/admin/menu/sede/sede', function () {
    return view('admin.menu.sede.sede');
});

Route::get('/admin/menu/usuario/usuario', function () {
    return view('admin.menu.usuario.usuario');
});

Route::get('/admin/menu/usuario/professor', function () {
    return view('admin.menu.usuario.professor');
});

Route::get('/admin/menu/usuario/aluno', function () {
    return view('admin.menu.usuario.aluno');
});



Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/users', function () {
    return view('users.paginaPricipal.inicio');
});

Route::get('/users/perfil', function () {
    return view('users.perfil.index');
});

Route::get('/users/sobre', function () {
    return view('users.paginaPricipal.sobreAcerca');
});

Route::get('/users/perfil/edit', function () {
    return view('users.perfil.etitarPerfil');
});


Route::get('/users/perfil/certificados', function () {
    return view('users.perfil.certificados');
});

Route::get('/users/perfil/datalhes', function () {
    return view('users.perfil.datalhes');
});

Route::get('/admin/menu/fequencia/fequencia', function () {
    return view('admin.menu.fequencia.fequencia');
});

Route::get('/admin/menu/provincia/provincia', function () {
    return view('admin.menu.provincia.provincia');
});

Route::get('/admin/menu/municipio/municipio', function () {
    return view('admin.menu.municipio.municipio');
});
Route::get('/admin/menu/academico/disciplina', function () {
    return view('admin.menu.academico.disciplina');
});

Route::get('/admin/menu/academico/matricula', function () {
    return view('admin.menu.academico.matricula');
});

Route::get('/admin/menu/academico/turma', function () {
    return view('admin.menu.academico.turma');
});

Route::get('/admin/menu/avaliacoes/avaliacoes', function () {
    return view('admin.menu.avaliacoes.avaliacoes');
});


Route::get('/admin/menu/usuario/usuario', function () {
    return view('admin.menu.usuario.usuario');
});

Route::get('/admin/menu/usuario/professor', function () {
    return view('admin.menu.usuario.professor');
});

Route::get('/admin/menu/usuario/aluno', function () {
    return view('admin.menu.usuario.aluno');
});



Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/users/perfil/curso', function () {
    return view('users.perfil.curso');
});

Route::get('/admin/menu/documento/documento', function () {
    return view('admin.menu.documento.documento');
});


Route::get('/', [AuthController::class,'login'])->name('auth.login.show');
Route::post('/login',[AuthController::class,'auth'])->name('auth.login');
Route::get('/logout',[AuthController::class,'logout'])->name('auth.logout');
Route::get('/register',[AuthController::class,'register'])->name('auth.register');



// Rotas das Sedes
Route::get('/admin/menu/sedes', [SedeController::class,'index'])->name("sede.index");
Route::post('/admin/menu/sedes/adicionar', [SedeController::class,'store'])->name("sede.store");
Route::get('/admin/menu/sede/edit/{sede}', [SedeController::class,'edit'])->name("sede.edit");
Route::put('/admin/menu/sede/{sede}', [SedeController::class,'update'])->name("sede.update");
Route::delete('/admin/menu/sedes/deletar/{sede}', [SedeController::class,'destroy'])->name("sede.destroy");

// Rotas das Actividades
Route::get('/admin/menu/actividades',[ActividadeController::class,'index'])->name('actividade.index');
Route::get('/admin/menu/actividade/edit/{actividade}',[ActividadeController::class,'edit'])->name('actividade.edit');
Route::put('/admin/menu/actividade/{actividade}',[ActividadeController::class,'update'])->name('actividade.update');
Route::post('/admin/menu/actividade/adicionar',[ActividadeController::class,'store'])->name('actividade.store');
Route::delete('/admin/menu/actividade/deletar/{actividade}',[ActividadeController::class,'destroy'])->name('actividade.destroy');

// Rotas dos Cursos
Route::get('/admin/menu/academico/cursos',[CursoController::class,'index'])->name('curso.index');
Route::get('/admin/menu/academico/curso/edit/{curso}',[CursoController::class,'edit'])->name('curso.edit');
Route::put('/admin/menu/academico/curso/{curso}',[CursoController::class,'update'])->name('curso.update');
Route::get('/admin/menu/academico/curso',[CursoController::class,'show'])->name('curso.show');
Route::post('/admin/menu/academico/curso/adicionar',[CursoController::class,'store'])->name('curso.store');
Route::delete('/admin/menu/academico/curso/deletar/{curso}',[CursoController::class,'destroy'])->name('curso.destroy');



Route::get('/users/cursos', function () {
    return view('users.paginaPricipal.cursos');
});

Route::get('/users/Detalhescursos', function () {
    return view('users.paginaPricipal.detalhesCursos');
});

Route::get('/users/actividades', function () {
    return view('users.paginaPricipal.actividades');
});

Route::get('/users/detalhesactivides', function () {
    return view('users.paginaPricipal.detalhesactividdes');
});

Route::get('/users/perfil/actividades', function () {
    return view('users.perfil.actividades');
});

Route::get('/users/perfil/actividadesVerperfil', function () {
    return view('users.perfil.detalhesActidades');
});

Route::get('/admin/menu/provincia/provincia', function () {
    return view('admin.menu.provincia.provincia');
});

Route::get('/admin/menu/municipio/municipio', function () {
    return view('admin.menu.municipio.municipio');
});
Route::get('/admin/menu/academico/disciplina', function () {
    return view('admin.menu.academico.disciplina');
});

Route::get('/admin/menu/academico/matricula', function () {
    return view('admin.menu.academico.matricula');
});

Route::get('/admin/menu/academico/turma', function () {
    return view('admin.menu.academico.turma');
});

Route::get('/admin/menu/avaliacoes/avaliacoes', function () {
    return view('admin.menu.avaliacoes.avaliacoes');
});


Route::get('/admin/menu/usuario/usuario', function () {
    return view('admin.menu.usuario.usuario');
});

Route::get('/admin/menu/usuario/professor', function () {
    return view('admin.menu.usuario.professor');
});

Route::get('/admin/menu/usuario/aluno', function () {
    return view('admin.menu.usuario.aluno');
});



Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/users/perfil/curso', function () {
    return view('users.perfil.curso');
});

Route::get('/admin/menu/documento/documento', function () {
    return view('admin.menu.documento.documento');
});


Route::get('/', [AuthController::class,'login'])->name('auth.login.show');
Route::post('/login',[AuthController::class,'auth'])->name('auth.login');
Route::get('/logout',[AuthController::class,'logout'])->name('auth.logout');
Route::get('/register',[AuthController::class,'register'])->name('auth.register');



// Rotas das Sedes
Route::get('/admin/menu/sedes', [SedeController::class,'index'])->name("sede.index");
Route::post('/admin/menu/sedes/adicionar', [SedeController::class,'store'])->name("sede.store");
Route::get('/admin/menu/sede/edit/{sede}', [SedeController::class,'edit'])->name("sede.edit");
Route::put('/admin/menu/sede/{sede}', [SedeController::class,'update'])->name("sede.update");
Route::delete('/admin/menu/sedes/deletar/{sede}', [SedeController::class,'destroy'])->name("sede.destroy");

// Rotas das Actividades
Route::get('/admin/menu/actividades',[ActividadeController::class,'index'])->name('actividade.index');
Route::get('/admin/menu/actividade/edit/{actividade}',[ActividadeController::class,'edit'])->name('actividade.edit');
Route::put('/admin/menu/actividade/{actividade}',[ActividadeController::class,'update'])->name('actividade.update');
Route::post('/admin/menu/actividade/adicionar',[ActividadeController::class,'store'])->name('actividade.store');
Route::delete('/admin/menu/actividade/deletar/{actividade}',[ActividadeController::class,'destroy'])->name('actividade.destroy');

// Rotas dos Cursos
Route::get('/admin/menu/academico/cursos',[CursoController::class,'index'])->name('curso.index');
Route::get('/admin/menu/academico/curso/edit/{curso}',[CursoController::class,'edit'])->name('curso.edit');
Route::put('/admin/menu/academico/curso/{curso}',[CursoController::class,'update'])->name('curso.update');
Route::get('/admin/menu/academico/curso',[CursoController::class,'show'])->name('curso.show');
Route::post('/admin/menu/academico/curso/adicionar',[CursoController::class,'store'])->name('curso.store');
Route::delete('/admin/menu/academico/curso/deletar/{curso}',[CursoController::class,'destroy'])->name('curso.destroy');



Route::get('/users/cursos', function () {
    return view('users.paginaPricipal.cursos');
});

Route::get('/users/Detalhescursos', function () {
    return view('users.paginaPricipal.detalhesCursos');
});

Route::get('/users/actividades', function () {
    return view('users.paginaPricipal.actividades');
});

Route::get('/users/detalhesactivides', function () {
    return view('users.paginaPricipal.detalhesactividdes');
});

Route::get('/users/perfil/actividades', function () {
    return view('users.perfil.actividades');
});

Route::get('/users/perfil/actividadesVerperfil', function () {
    return view('users.perfil.detalhesActidades');
});
