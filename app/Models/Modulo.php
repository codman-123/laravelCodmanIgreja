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

    public function curso(){
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function sede(){
        return $this->belongsTo(Sede::class);
    }
    
    public function submodulos()
    {
        return $this->hasMany(SubModulo::class);
    }
}
