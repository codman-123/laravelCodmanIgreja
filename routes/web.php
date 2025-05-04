<?php

use App\Http\Controllers\auth\NivelAcessoController;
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

Route::get('/admin/menu/academico/curso', function () {
    return view('admin.menu.academico.curso');
});

Route::prefix('admin/menu/acesso')->name('admin.acesso.')->group(function () {
    Route::get('/index', [NivelAcessoController::class, 'index'])->name('index');
    Route::post('/index', [NivelAcessoController::class, 'store'])->name('store');
    Route::delete('/delete/{id}', [NivelAcessoController::class, 'delete'])->name('delete');
    Route::put('/update/{id}', [NivelAcessoController::class, 'update'])->name('update');
});
/*
Route::get('/admin/menu/academico/matricula', function () {
    return view('admin.menu.academico.matricula');
}); */

Route::get('/admin/menu/academico/turma', function () {
    return view('admin.menu.academico.turma');
});

Route::get('/admin/menu/avaliacoes/avaliacoes', function () {
    return view('admin.menu.avaliacoes.avaliacoes');
});

Route::get('/admin/menu/actividades/actividades', function () {
    return view('admin.menu.actividades.actividades');
});

/* Route::get('/admin/menu/documento/documento', function () {
    return view('admin.menu.documento.documento');
});
 */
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

/* registration */
Route::group([
    'prefix' => '/admin/menu/usuario/matricula'
], function () {
    Route::get('', ['as' => 'admin.menu.academic.registration', 'uses' => 'App\Http\Controllers\Admin\Registration@list']);
    /* CRUD */
    Route::post('store', ['as' => 'admin.menu.academic.registration.store', 'uses' => 'App\Http\Controllers\Admin\Registration@store']);
    Route::get('remove/{id}', ['as' => 'admin.menu.academic.registration.remove', 'uses' => 'App\Http\Controllers\Admin\Registration@remove']);
    Route::post('update/{id}', ['as' => 'admin.menu.academic.registration.update', 'uses' => 'App\Http\Controllers\Admin\Registration@update']);
});

/* docs */
Route::group([
    'prefix' => '/admin/menu/documentos'
], function () {
    Route::get('', ['as' => 'admin.menu.docs', 'uses' => 'App\Http\Controllers\Admin\Docs@list']);
    /* CRUD */
    Route::post('store', ['as' => 'admin.menu.docs.store', 'uses' => 'App\Http\Controllers\Admin\Docs@store']);
    Route::post('update/{id}', ['as' => 'admin.menu.docs.update', 'uses' => 'App\Http\Controllers\Admin\Docs@update']);
    Route::get('remove/{id}', ['as' => 'admin.menu.docs.remove', 'uses' => 'App\Http\Controllers\Admin\Docs@remove']);
});

/* Students */
Route::group([
    'prefix' => '/admin/menu/usuario/aluno'
], function(){
    Route::get('', ['as' => 'admin.menu.user.student', 'uses' => 'App\Http\Controllers\Admin\Student@list']);
    /* CRUD */
    Route::get('remove/{id}', ['as' => 'admin.menu.user.student.remove', 'uses' => 'App\Http\Controllers\Admin\Student@remove']);
    Route::post('store', ['as' => 'admin.menu.user.student.store', 'uses' => 'App\Http\Controllers\Admin\Student@store']);
    Route::post('update/{id}', ['as' => 'admin.menu.user.student.update', 'uses' => 'App\Http\Controllers\Admin\Student@update']);
});


Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/', function () {
    return view('admin.registo');
});


