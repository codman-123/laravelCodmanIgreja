<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{

    protected $fillable =[
        "descricao",
        "path",
        "tipo",
        "curso_id",
        "disciplina_id",
        "sede_id",
        "status",
    ];

    public function curso(){
        return $this->belongsTo(Curso::class);
    }


    public function disciplina(){
        return $this->belongsTo(Disciplina::class);
    }
}
