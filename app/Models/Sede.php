<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'telefone', 'email', 'data_fundacao', 'capacidade_de_alunos', 'provincia_id', 'status', 'tipo'];

    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }
}
