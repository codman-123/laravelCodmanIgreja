<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{

    protected $fillable = [
        'turma_id',
        'aluno_id',
        'sede_id',
        'data',
        'hora_entrada',
        'hora_saida',
        'observacoes',
        'status'
    ];
    
    public function turma(){
        return $this->belongsTo(Turma::class);
    }
    public function aluno(){
        return $this->belongsTo(Aluno::class);
    }
    public function sede(){
        return $this->belongsTo(Sede::class);
    }
}
