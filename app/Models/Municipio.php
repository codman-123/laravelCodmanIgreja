<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{

    protected $fillable = [
        "nome",
        "provincia_id",
    ];


    public function sede(){
        return $this->hasMany(Sede::class);
    }

    public function provincia(){
        return $this->belongsTo(Provincia::class,'provincia_id');
    }
}
