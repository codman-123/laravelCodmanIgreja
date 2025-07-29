<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    protected $fillable = [
        "nome",
        "sigla",
        
    ];

    public function municipios(){
        return $this->hasMany(Municipio::class,'provincia_id');
    }


    public function sedes(){
        return $this->hasMany(Sede::class);
    }
}
