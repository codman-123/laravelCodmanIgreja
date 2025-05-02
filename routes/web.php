<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('admin.registo');
});
