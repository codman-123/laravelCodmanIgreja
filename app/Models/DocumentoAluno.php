<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoAluno extends Model
{
    protected $fillable = [
        "nome",
        "path",
        "aluno_id",
    ];

    public function aluno(){
        return $this->belongsTo(User::class);
    }
}
