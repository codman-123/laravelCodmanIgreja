<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/menu/academico/curso', function () {
    return view('admin.menu.academico.curso');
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

