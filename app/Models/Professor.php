<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
class Professor extends Authenticatable
{
    protected $fillable = [
        'nome',
        'sobrenome',
        'email',
        'bi',
        'telefone',
        'password',
        'data_nascimento',
        'tipo',
        'sede_id',
        'nivel_acesso_id',
        'status'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'data_nascimento' => 'date',
        'status' => 'boolean'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function nivelAcesso()
    {
        return $this->belongsTo(NivelAcesso::class);
    }

}
