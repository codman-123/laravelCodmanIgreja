<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    
    protected $fillable = [
        "nome",
        "telefone",
        "email",
        "data_fundacao",
        "capacadade_de_alunos",
        "provincia_id",
        "tipo",
        "status",
    ];

    public function provincia(){
        return $this->belongsTo(Provincia::class);
    }

    public function cursos(){
        return $this->hasMany(Curso::class);
    }

    public function users(){
        return $this->hasMany(User::class);
    }

    
    public function alunos(){
        return $this->hasMany(Aluno::class);
    }
    
    public function turmas(){
        return $this->hasMany(Turma::class);
    }
    public function actividades(){
        return $this->hasMany(Actividade::class);
    }
}
