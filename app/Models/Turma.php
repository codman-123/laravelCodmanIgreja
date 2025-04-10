<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    
    protected $fillable =[
        "capacidade",
        "status",
        "horario",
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

    public function turma(){
        return $this->hasMany(Matricula::class);
    }
}

