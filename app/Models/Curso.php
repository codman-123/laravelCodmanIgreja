<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = [
        "nome",
        "descricao",
        "horario_inicio",
        "horario_fim",
        "status",
        "duracao",
        "sede_id",
        "status",
    ];

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function turmas(){
        return $this->hasMany(Turma::class);
    }

    public function documentos(){
        return $this->hasMany(Documento::class);
    }

    public function status(){
        return $this->belongsTo(Status::class);
    }
}
