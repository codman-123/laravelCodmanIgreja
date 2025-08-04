<?php

namespace App\Models;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'sobrenome',
        'email',
        'google_id',
        'telefone',
        'municipio_id',
        'genero',
        'bi',
        'status',
        'data_nascimento',
        'nivel_acesso_id',
        'nivel_academico_id',
        'password',
        'foto_perfil',
        'sede_id',
        'email_verified_at'
    ];


    public function gruposDirigidos() {
        return $this->hasMany(Grupo::class); // se for o criador
    }

    public function departamentosDirigidos() {
        return $this->hasMany(Departamento::class); // se for o criador
    }
        public function departamentos()
    {
        return $this->belongsToMany(Departamento::class, 'departamento_user', 'user_id', 'departamento_id');
    }

    public function documentos(){
        return $this->hasMany(DocumentoAluno::class,"aluno_id");
    }
    public function nivel_acesso()
    {
        return $this->belongsTo(NivelAcesso::class, 'nivel_acesso_id');
    }

    public function solicitacoesEnviadas()
    {
        return $this->hasMany(Solicitacao::class, 'emissor_id');
    }

    public function solicitacoesRecebidas()
    {
        return $this->hasMany(Solicitacao::class, 'destinatario_id');
    }
    public function matricula()
    {
        return $this->hasOne(Matricula::class, 'user_id');
    }
   public function nivel_academico()
    {
        return $this->belongsTo(NivelAcademico::class, 'nivel_academico_id');
    }
    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }
    public function turma()
    {
        return $this->hasOneThrough(Turma::class, Matricula::class, 'user_id', 'id', 'id', 'turma_id');
    }
    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class, 'user_id');
    }

    public function avaliacoes()
    {
        return $this->hasMany(\App\Models\Avaliacao::class);
    }
    public function frequencias()
    {
        return $this->hasMany(Frequencia::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'user_id');
    }

    public function notificacoes()
    {
        return $this->hasMany(Notificacao::class);
    }

    public function notificacoesNaoLidas()
    {
        return $this->hasMany(Notificacao::class)->naoLidas();
    }

    public function grupos() {
        return $this->belongsToMany(Grupo::class, 'grupo_user');
    }

   

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'data_nascimento' => 'date:Y-m-d',
        'status' => 'string'
    ];
}
