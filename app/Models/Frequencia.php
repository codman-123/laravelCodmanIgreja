<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{
    use HasFactory;

    protected $fillable = ['matricula_id', 'presenca', 'observacoes'];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }
}
