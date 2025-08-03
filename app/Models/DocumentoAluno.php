<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoAluno extends Model
{
    protected $fillable = [
        "nome",
        "path",
        "aluno_id",
        "sede_id",
    ];

    public function aluno(){
        return $this->belongsTo(User::class);
    }
    public function sede(){
        return $this->belongsTo(Sede::class);
    }
}
