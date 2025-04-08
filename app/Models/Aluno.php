<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'email', 'telefone', 'bi', 'password', 'data_nascimento', 'sede_id'];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
