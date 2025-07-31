<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frequencia_actividade extends Model
{
    use HasFactory;
    protected $table = 'frequencias_actividades';
    protected $fillable = [
        'user_id',
        'sede_id',
        'actividade_id',
        'hora_inicio',
        'hora_fim',
        'data_inicio',
        'data_fim',
        'status',
        'observacoes',
        'dia_semana',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function sede() { return $this->belongsTo(Sede::class); }
    public function actividade() { return $this->belongsTo(Actividade::class); }
}
