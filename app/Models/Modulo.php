<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $fillable = [
        "nome",
        "status",
        "curso_id",
        "descriacao",
        "sede_id",
    ];

    public function cursos(){
        return $this->hasOne(Curso::class);
    }

    public function sede(){
        return $this->belongsTo(Sede::class);
    }
    
    public function submodulos()
    {
        return $this->hasMany(SubModulo::class);
    }
}
