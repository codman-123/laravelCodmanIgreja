<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    use HasFactory;

    protected $fillable = ['capacidade', 'status', 'horario', 'sede_id', 'curso_id', 'professor_id'];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}

