<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $fillable = [
        "status",
        "turma_id",
        "valor",
        "aluno_id",
        "sede_id",
    ];

    public function frequencia(){
        return $this->hasOne(Frequencia::class);
    }

    public function aluno(){
        return $this->belongsTo(Aluno::class);
    }

    public function turma(){
        return $this->belongsTo(Aluno::class);
    }
}
