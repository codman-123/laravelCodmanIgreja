<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{

    protected $fillable =[
        "nome",
        "capacidade",
        "status",
        "horario_inicio",
        "horario_fim",
        "sede_id",
        "curso_id",
        "professor_id",
    ];

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function curso(){
        return $this->belongsTo(Curso::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function matricula(){
        return $this->hasMany(Matricula::class);
    }
    public function professor()
    {
        return $this->belongsTo(Professor::class);
    }
}
