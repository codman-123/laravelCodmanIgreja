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
        'status',
        'observacoes',
        'hora_entrada',
        'hora_saida',
    ];

    public function aluno()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class, 'turma_id');
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }
}
