<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $fillable = [
        "status",
        "turma_id",
        "data_matricula",
        "user_id",
        "sede_id",
    ];

    public function frequencia(){
        return $this->hasOne(Frequencia::class);
    }

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turma(){
        return $this->belongsTo(Turma::class);
    }
     public function aluno()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
