<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    protected $table = "avaliacoes";

    protected $fillable = [
        "nota",
        "descricao",
        "tipo_de_avaliacao",
        "disciplina_id",
        "aluno_id",
        "professor_id",
        "sede_id",
        "status",
    ];

    public function aluno(){
        return $this->belongsTo(Aluno::class);
    }

    public function professor(){
        return $this->belongsTo(User::class);
    }

    public function disciplina(){
        return $this->belongsTo(Disciplina::class);
    }

}
