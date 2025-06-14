<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{

    protected $fillable = [
        'turma_id',
        'user_id',
        'sede_id',
        'data',
        'presenca',
        'observacoes',
        'status',
    ];

    public function turma(){
        return $this->belongsTo(Turma::class);
    }
    public function sede(){
        return $this->belongsTo(Sede::class);
    }
}
