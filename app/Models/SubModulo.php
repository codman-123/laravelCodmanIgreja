<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubModulo extends Model
{
    

    protected $fillable = [
        "nome",
        "status",
        "modulo_id",
        "descricao",
        "sede_id",
    ];
    protected $table = 'submodulos';

    public function modulo(){
        return $this->belongsTo(Modulo::class);
    }

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class, 'submodulo_id');
    }
}
