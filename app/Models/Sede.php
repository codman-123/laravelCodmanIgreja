<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{

    protected $fillable = [
        "user_id",
        "nome",
        "telefone",
        "email",
        "data_fundacao",
        "capacidade_de_alunos",
        "tipo",
        "status",
        "provincia_id",
        "tipo_de_sede",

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

    public function turmas(){
        return $this->hasMany(Turma::class);
    }
    public function actividades(){
        return $this->hasMany(Actividade::class);
    }
}
