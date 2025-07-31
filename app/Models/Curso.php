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

    // No modelo Curso.php
    public function turmas()
    {
        return $this->hasManyThrough(
            Turma::class,      // Modelo final
            Modulo::class,     // Modelo intermediário (módulos)
            'curso_id',        // FK em módulos (referencia cursos)
            'submodulo_id',    // FK em turmas (referencia submódulos)
            'id',              // PK em cursos
            'id'               // PK em módulos
        );
    }
}
