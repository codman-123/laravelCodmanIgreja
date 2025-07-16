<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{

    protected $fillable = [
        "nome",
        "capacidade",
        "status",
        "data_inicio",
        "data_fim",
        "horario_inicio",
        "horario_fim",
        "sede_id",
        "user_id",
        "submodulo_id",
    ];

    public function matricula()
    {
        return $this->hasMany(Matricula::class);
    }
    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class);
    }
    public function professor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function submodulo()
    {
        return $this->belongsTo(SubModulo::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
    public function actividades()
    {
        return $this->hasMany(Actividade::class);
    }

    public function frequencias()
    {
        return $this->hasMany(Frequencia::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'turma_user', 'turma_id', 'user_id');
    }
    public function alunos()
    {
        return $this->belongsToMany(User::class, 'matriculas', 'turma_id', 'user_id')
            ->wherePivot('status', 'active');
    }
    public function curso(){
        return $this->belongsTo(Curso::class, 'curso_id');
    }

}
