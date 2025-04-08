<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
=======
>>>>>>> f3750ab75920701c5cf5070b6e158b008b67a747
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
<<<<<<< HEAD
    use HasFactory;

    protected $fillable = ['descricao', 'tipo', 'path', 'curso_id', 'disciplina_id'];
=======
    
    protected $fillable =[
        "descricao",
        "path",
        "tipo",
        "curso_id",
        "disciplina_id",
    ];

    public function curso(){
        return $this->belongsTo(Curso::class);
    }

    
    public function disciplina(){
        return $this->belongsTo(Disciplina::class);
    }
>>>>>>> f3750ab75920701c5cf5070b6e158b008b67a747
}
