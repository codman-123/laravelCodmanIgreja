<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    protected $table = "avaliacoes";

    protected $fillable = [
        "nota",
        "descricao",
        "tipo_avaliacao",
        "user_id",
        "data_avaliacao",
        "modulo_id",
        "turma_id",
        "curso_id",
        "sede_id",
        "status",
    ];


    public function sede(){
        return $this->belongsTo(Sede::class);
    }
    public function curso(){
        return $this->belongsTo(Curso::class);
    }
    public function turma(){
        return $this->belongsTo(Turma::class);
    }
    public function modulo(){
        return $this->belongsTo(Modulo::class);
    }
    public function users(){
        return $this->belongsTo(User::class);
    }

}
