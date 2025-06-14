<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubModulo extends Model
{
    protected $fillable = [
        "nome",
        "status",
        "modulo_id",
        "descriacao",
        "sede_id",
    ];

    public function modulos(){
        return $this->hasOne(Modulo::class);
    }

    public function sede(){
        return $this->belongsTo(Sede::class);
    }
}
