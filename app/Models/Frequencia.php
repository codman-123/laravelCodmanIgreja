<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{

    protected $fillable = [
        "presencas",
        "observacoes",
        "matricula_id",
        "sede_id",
        "status",
    ];

    public function matricula(){
        return $this->belongsTo(Matricula::class);
    }
}
