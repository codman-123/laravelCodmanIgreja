<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{

    protected $fillable = [
        "nome",
        "telefone",
        "email",
        "data_fundacao",
        "capacidade_de_alunos",
        "tipo",
        "status",
        "provincia_id",
        "tipo_de_sede",
    ];

    public function departamentos(){      
        return $this->hasMany(Departamento::class);
    }
    
    public function grupos(){      
        return $this->hasMany(Grupo::class);
    }

    public function provincia(){
        return $this->belongsTo(Provincia::class, 'provincia_id');
    }

    public function modulos(){
        return $this->hasMany(Modulo::class);
    }

    public function cursos(){
        return $this->hasMany(Curso::class);
    }

    public function users(){
        return $this->hasMany(User::class);
    }

    public function turmas(){
        return $this->hasMany(Turma::class);
    }
    
    public function actividades(){
        return $this->hasMany(Actividade::class);
    }

    public function documentosAlunos(){
        return $this->hasMany(DocumentoAluno::class);
    }
     public function solicitacoes(){
        return $this->hasMany(Solicitacao::class);
    }
    protected $casts = [
        'data_fundacao' => 'date',
    ];
}
