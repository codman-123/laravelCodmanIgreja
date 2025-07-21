<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividade extends Model
{
    protected $fillable = [
        "nome",
        "descricao",
        "data_inicio",
        "data_fim",
        "horario_inicio",
        "horario_fim",
        "local",
        "sede_id",
        "status",
    ];

    public function sede(){
        return $this->belongsTo(Sede::class);
    }
}
