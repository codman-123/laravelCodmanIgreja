<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{
    
    protected $fillable = [
        "presencas",
        "observacoes",
        "matricula_id",
    ];

    public function matricula(){
        return $this->belongsTo(Matricula::class);
    }
}
