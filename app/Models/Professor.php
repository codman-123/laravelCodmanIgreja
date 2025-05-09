<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    protected $fillable = [
        'nome',
        'sobrenome',
        'email',
        'telefone',
        'bi',
        'status',
        'tipo',
        'data_nascimento',
        'sede_id',
        'nivel_acesso_id',
        'password',
    ];

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turmas(){
        return $this->hasMany(Turma::class);
    }

    public function cursos(){
        return $this->belongsTo(Curso::class);
    }
    public function nivel_acesso()
    {
        return $this->belongsTo(NivelAcesso::class, 'nivel_acesso_id');
    }
}
