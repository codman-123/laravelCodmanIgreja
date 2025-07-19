<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = [
        "nome",
        "capa",
        "descricao",
        "horario_inicio",
        "horario_fim",
        "duracao",
        "sede_id",
        "status",
    ];

    public function sede(){
        return $this->belongsTo(Sede::class);
    }

    public function modulos()
    {
        return $this->hasMany(Modulo::class, 'curso_id');
    }

    public function submodulos()
    {
        return $this->hasMany(Submodulo::class, 'modulo_id');
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class, 'id_curso');
    }
}
