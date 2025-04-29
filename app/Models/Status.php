<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = "status";
    protected $fillable = [
        "nome"
    ];

    public function cursos(){
        return $this->hasMany(Curso::class);
    }
    
    public function sedes(){
        return $this->hasMany(Sede::class);
    }
}
