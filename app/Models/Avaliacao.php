<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    protected $table = "avaliacoes";

    protected $fillable = [
        'nota_id',
        'descricao',
        'data_avaliacao',
        'tipo_avaliacao_id',
        'status',
        'sede_id',
        'user_id',
        'professor_id',
        'turma_id',
        'curso_id',
    ];


    public function sede(){
        return $this->belongsTo(Sede::class);
    }
    public function curso(){
        return $this->belongsTo(Curso::class);
    }
    public function turma(){
        return $this->belongsTo(Turma::class);
    }
    public function modulo(){
        return $this->belongsTo(Modulo::class);
    }
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function aluno(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function nota(){
        return $this->belongsTo(Nota::class);
    }
    public function tipoAvaliacao(){
        return $this->belongsTo(TipoAvaliacao::class);
    }
    public function professor(){
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function submodulo(){
        return $this->belongsTo(SubModulo::class);
    }


}
