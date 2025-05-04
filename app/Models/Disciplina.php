<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    protected $fillable =[
        "nome",
        "descricao",
        "status",
        "professor_id",
    ];

    
    public function avaliacoes(){
        return $this->hasMany(Avaliacao::class);
    }

    public function documentos(){
        return $this->hasMany(Documento::class);
    }
    
    public function professor(){
        return $this->belongsTo(User::class);
    }
}
