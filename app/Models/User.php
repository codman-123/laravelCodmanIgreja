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
        'telefone',
        'municipio_id',
        'genero',
        'bi',
        'status',
        'data_nascimento',
        'nivel_acesso_id',
        'password',
        'foto_perfil',
        'sede_id'
    ];
    
    public function documentos(){
        return $this->hasMany(DocumentoAluno::class);
    }
    public function nivel_acesso()
    {
        return $this->belongsTo(NivelAcesso::class, 'nivel_acesso_id');
    }
    public function matricula()
    {
        return $this->hasOne(Matricula::class, 'user_id');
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
        return $this->belongsToMany(Turma::class, 'turma_user', 'user_id', 'turma_id');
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
